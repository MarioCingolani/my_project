<?php

namespace App\Controller\Api;

use App\Exception\ApiException;
use App\Service\CartManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/cart')]
class CartController extends AbstractController
{
    public function __construct(private readonly CartManager $cartManager)
    {
    }

    #[Route('', methods: ['GET'])]
    public function show(Request $request): JsonResponse
    {
        try {
            $token = $this->cartManager->resolveGuestToken($request);
            $cart = $this->cartManager->getOrCreateCart($token);

            return $this->json($this->cartManager->serializeCart($cart));
        } catch (ApiException $exception) {
            return $this->json(['message' => $exception->getMessage()], $exception->getStatusCode());
        }
    }

    #[Route('/items', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        try {
            $token = $this->cartManager->resolveGuestToken($request);
            $payload = json_decode((string) $request->getContent(), true, 512, JSON_THROW_ON_ERROR);

            return $this->json(
                $this->cartManager->addProduct($token, (int) $payload['productId'], (int) $payload['quantity']),
                201
            );
        } catch (ApiException $exception) {
            return $this->json(['message' => $exception->getMessage()], $exception->getStatusCode());
        } catch (\JsonException) {
            return $this->json(['message' => 'Invalid JSON payload.'], 400);
        } catch (\DomainException $exception) {
            return $this->json(['message' => $exception->getMessage()], 409);
        }
    }

    #[Route('/items/{productId}', methods: ['PATCH'])]
    public function update(int $productId, Request $request): JsonResponse
    {
        try {
            $token = $this->cartManager->resolveGuestToken($request);
            $payload = json_decode((string) $request->getContent(), true, 512, JSON_THROW_ON_ERROR);

            return $this->json(
                $this->cartManager->updateProductQuantity($token, $productId, (int) $payload['quantity'])
            );
        } catch (ApiException $exception) {
            return $this->json(['message' => $exception->getMessage()], $exception->getStatusCode());
        } catch (\JsonException) {
            return $this->json(['message' => 'Invalid JSON payload.'], 400);
        } catch (\DomainException $exception) {
            return $this->json(['message' => $exception->getMessage()], 409);
        }
    }

    #[Route('/items/{productId}', methods: ['DELETE'])]
    public function delete(int $productId, Request $request): JsonResponse
    {
        try {
            $token = $this->cartManager->resolveGuestToken($request);

            return $this->json($this->cartManager->removeProduct($token, $productId));
        } catch (ApiException $exception) {
            return $this->json(['message' => $exception->getMessage()], $exception->getStatusCode());
        }
    }
}
