<?php

namespace App\Service;

use App\Entity\Product;

class PriceCalculator
{
    public function getUnitPrice(Product $product, int $quantity): int
    {
        foreach ($product->getQuantityPrices() as $rule) {
            if ($rule->matchesQuantity($quantity)) {
                return $rule->getUnitPrice();
            }
        }

        return $product->getDiscountedBasePrice();
    }
}
