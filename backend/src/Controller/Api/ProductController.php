<?php

namespace App\Controller\Api;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\PriceCalculator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly PriceCalculator $priceCalculator,
    ) {
    }

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $products = array_map(
            fn (Product $product) => $this->serializeProductCard($product),
            $this->productRepository->findAllOrdered()
        );

        return $this->json($products);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $product = $this->productRepository->find($id);

        if (!$product instanceof Product) {
            return $this->json(['message' => 'Product not found.'], 404);
        }

        return $this->json([
            'id' => $product->getId(),
            'sku' => $product->getSku(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'image' => $product->getImage(),
            'basePrice' => $product->getBasePrice(),
            'discountType' => $product->getDiscountType(),
            'discountValue' => $product->getDiscountValue(),
            'finalBasePrice' => $product->getDiscountedBasePrice(),
            'availableQuantity' => $product->getAvailableQuantity(),
            'quantityPrices' => array_map(fn ($rule) => [
                'minQuantity' => $rule->getMinQuantity(),
                'maxQuantity' => $rule->getMaxQuantity(),
                'unitPrice' => $rule->getUnitPrice(),
            ], $product->getQuantityPrices()->toArray()),
            'relatedProducts' => array_map(
                fn (Product $related) => $this->serializeProductCard($related),
                $product->getRelatedProducts()->toArray()
            ),
        ]);
    }

    private function serializeProductCard(Product $product): array
    {
        return [
            'id' => $product->getId(),
            'sku' => $product->getSku(),
            'name' => $product->getName(),
            'image' => $product->getImage(),
            'price' => $this->priceCalculator->getUnitPrice($product, 1),
            'availableQuantity' => $product->getAvailableQuantity(),
        ];
    }
}
