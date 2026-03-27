<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Table(name: 'product')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 64, unique: true)]
    private string $sku;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 500)]
    private string $image;

    #[ORM\Column]
    private int $basePrice;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $discountType = null;

    #[ORM\Column(nullable: true)]
    private ?int $discountValue = null;

    #[ORM\Column]
    private int $availableQuantity = 0;

    #[ORM\OneToMany(mappedBy: 'product', targetEntity: ProductQuantityPrice::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['minQuantity' => 'ASC'])]
    private Collection $quantityPrices;

    #[ORM\ManyToMany(targetEntity: self::class)]
    #[ORM\JoinTable(name: 'product_related_product')]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'related_product_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $relatedProducts;

    public function __construct()
    {
        $this->quantityPrices = new ArrayCollection();
        $this->relatedProducts = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getSku(): string { return $this->sku; }
    public function setSku(string $sku): self { $this->sku = $sku; return $this; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }
    public function getImage(): string { return $this->image; }
    public function setImage(string $image): self { $this->image = $image; return $this; }
    public function getBasePrice(): int { return $this->basePrice; }
    public function setBasePrice(int $basePrice): self { $this->basePrice = $basePrice; return $this; }
    public function getDiscountType(): ?string { return $this->discountType; }
    public function setDiscountType(?string $discountType): self { $this->discountType = $discountType; return $this; }
    public function getDiscountValue(): ?int { return $this->discountValue; }
    public function setDiscountValue(?int $discountValue): self { $this->discountValue = $discountValue; return $this; }
    public function getAvailableQuantity(): int { return $this->availableQuantity; }
    public function setAvailableQuantity(int $availableQuantity): self { $this->availableQuantity = $availableQuantity; return $this; }

    /** @return Collection<int, ProductQuantityPrice> */
    public function getQuantityPrices(): Collection { return $this->quantityPrices; }

    public function addQuantityPrice(ProductQuantityPrice $price): self
    {
        if (!$this->quantityPrices->contains($price)) {
            $this->quantityPrices->add($price);
            $price->setProduct($this);
        }

        return $this;
    }

    /** @return Collection<int, self> */
    public function getRelatedProducts(): Collection { return $this->relatedProducts; }

    public function addRelatedProduct(self $product): self
    {
        if (!$this->relatedProducts->contains($product)) {
            $this->relatedProducts->add($product);
        }

        return $this;
    }

    public function getDiscountedBasePrice(): int
    {
        if ($this->discountType === null || $this->discountValue === null) {
            return $this->basePrice;
        }

        if ($this->discountType === 'percentage') {
            return max(0, (int) round($this->basePrice * (100 - $this->discountValue) / 100));
        }

        if ($this->discountType === 'fixed') {
            return max(0, $this->basePrice - $this->discountValue);
        }

        return $this->basePrice;
    }

    public function decreaseAvailability(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero.');
        }

        if ($this->availableQuantity < $quantity) {
            throw new \DomainException('Not enough stock available.');
        }

        $this->availableQuantity -= $quantity;
    }

    public function increaseAvailability(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero.');
        }

        $this->availableQuantity += $quantity;
    }
}
