<?php

namespace App\Service;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Exception\ApiException;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

class CartManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ProductRepository $productRepository,
        private readonly PriceCalculator $priceCalculator,
    ) {
    }

    public function resolveGuestToken(Request $request): string
    {
        $token = $request->headers->get('X-Guest-Token');

        if (!is_string($token) || trim($token) === '') {
            throw new ApiException(400, 'Missing X-Guest-Token header.');
        }

        return $token;
    }

    public function getOrCreateCart(string $guestToken): Cart
    {
        $cart = $this->entityManager->getRepository(Cart::class)->findOneBy(['guestToken' => $guestToken]);

        if ($cart instanceof Cart) {
            return $cart;
        }

        $cart = (new Cart())->setGuestToken($guestToken);
        $this->entityManager->persist($cart);
        $this->entityManager->flush();

        return $cart;
    }

    public function addProduct(string $guestToken, int $productId, int $quantity): array
    {
        if ($quantity <= 0) {
            throw new ApiException(422, 'Attenzione il valore da inserire deve essere maggiore di 0');
        }
        if ($quantity > 999) {
            throw new ApiException(422, 'La quantita inserita è troppo grande.');
        }


        $this->entityManager->wrapInTransaction(function () use ($guestToken, $productId, $quantity): void {
            $cart = $this->getOrCreateCart($guestToken);
            $product = $this->productRepository->findForUpdate($productId);

            if ($product === null) {
                throw new ApiException(404, 'Product not found.');
            }

            $product->decreaseAvailability($quantity);

            $existingItem = $cart->findItemForProduct($product);

            if ($existingItem instanceof CartItem) {
                $existingItem->setQuantity($existingItem->getQuantity() + $quantity);
            } else {
                $item = (new CartItem())
                    ->setCart($cart)
                    ->setProduct($product)
                    ->setQuantity($quantity);

                $cart->addItem($item);
                $this->entityManager->persist($item);
            }

            $this->entityManager->flush();
        });

        return $this->serializeCart($this->getOrCreateCart($guestToken));
    }

    public function updateProductQuantity(string $guestToken, int $productId, int $quantity): array
    {
        if ($quantity < 0) {
            throw new ApiException(422, 'Quantity cannot be negative.');
        }

        if ($quantity > 999) {
            throw new ApiException(422, 'Quantity too large.');
        }
        $this->entityManager->wrapInTransaction(function () use ($guestToken, $productId, $quantity): void {
            $cart = $this->getOrCreateCart($guestToken);
            $product = $this->productRepository->findForUpdate($productId);

            if ($product === null) {
                throw new ApiException(404, 'Product not found.');
            }

            $item = $cart->findItemForProduct($product);

            if (!$item instanceof CartItem) {
                throw new ApiException(404, 'Cart item not found.');
            }

            $currentQuantity = $item->getQuantity();
            $delta = $quantity - $currentQuantity;

            if ($quantity === 0) {
                $product->increaseAvailability($currentQuantity);
                $cart->removeItem($item);
                $this->entityManager->remove($item);
            } elseif ($delta > 0) {
                $product->decreaseAvailability($delta);
                $item->setQuantity($quantity);
            } elseif ($delta < 0) {
                $product->increaseAvailability(abs($delta));
                $item->setQuantity($quantity);
            }

            $this->entityManager->flush();
        });

        return $this->serializeCart($this->getOrCreateCart($guestToken));
    }

    public function removeProduct(string $guestToken, int $productId): array
    {
        $this->entityManager->wrapInTransaction(function () use ($guestToken, $productId): void {
            $cart = $this->getOrCreateCart($guestToken);
            $product = $this->productRepository->findForUpdate($productId);

            if ($product === null) {
                throw new ApiException(404, 'Product not found.');
            }

            $item = $cart->findItemForProduct($product);

            if (!$item instanceof CartItem) {
                throw new ApiException(404, 'Cart item not found.');
            }

            $product->increaseAvailability($item->getQuantity());
            $cart->removeItem($item);
            $this->entityManager->remove($item);
            $this->entityManager->flush();
        });

        return $this->serializeCart($this->getOrCreateCart($guestToken));
    }

    public function serializeCart(Cart $cart): array
    {
        $items = [];
        $total = 0;

        foreach ($cart->getItems() as $item) {
            $unitPrice = $this->priceCalculator->getUnitPrice($item->getProduct(), $item->getQuantity());
            $lineTotal = $unitPrice * $item->getQuantity();
            $total += $lineTotal;

            $items[] = [
                'productId' => $item->getProduct()->getId(),
                'sku' => $item->getProduct()->getSku(),
                'name' => $item->getProduct()->getName(),
                'image' => $item->getProduct()->getImage(),
                'availableQuantity' => $item->getProduct()->getAvailableQuantity(),
                'quantity' => $item->getQuantity(),
                'unitPrice' => $unitPrice,
                'lineTotal' => $lineTotal,
            ];
        }

        return [
            'guestToken' => $cart->getGuestToken(),
            'items' => $items,
            'total' => $total,
            'currency' => 'EUR',
        ];
    }
}
