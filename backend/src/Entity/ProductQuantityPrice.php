<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'product_quantity_price')]
class ProductQuantityPrice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'quantityPrices')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Product $product;

    #[ORM\Column]
    private int $minQuantity;

    #[ORM\Column(nullable: true)]
    private ?int $maxQuantity = null;

    #[ORM\Column]
    private int $unitPrice;

    public function getId(): ?int { return $this->id; }
    public function getProduct(): Product { return $this->product; }
    public function setProduct(Product $product): self { $this->product = $product; return $this; }
    public function getMinQuantity(): int { return $this->minQuantity; }
    public function setMinQuantity(int $minQuantity): self { $this->minQuantity = $minQuantity; return $this; }
    public function getMaxQuantity(): ?int { return $this->maxQuantity; }
    public function setMaxQuantity(?int $maxQuantity): self { $this->maxQuantity = $maxQuantity; return $this; }
    public function getUnitPrice(): int { return $this->unitPrice; }
    public function setUnitPrice(int $unitPrice): self { $this->unitPrice = $unitPrice; return $this; }

    public function matchesQuantity(int $quantity): bool
    {
        if ($quantity < $this->minQuantity) {
            return false;
        }

        return $this->maxQuantity === null || $quantity <= $this->maxQuantity;
    }
}
