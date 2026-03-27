<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\ProductQuantityPrice;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $products = [];

        $products[] = $this->makeProduct(
            sku: 'CAM-001',
            name: 'Mirrorless Camera',
            description: 'Fotocamera compatta e versatile per contenuti e viaggi.',
            image: 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1200&auto=format&fit=crop',
            basePrice: 89900,
            stock: 8,
            discountType: 'percentage',
            discountValue: 10
        );

        $products[] = $this->makeProduct(
            sku: 'AUD-001',
            name: 'Wireless Headphones',
            description: 'Cuffie wireless con cancellazione del rumore e autonomia estesa.',
            image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1200&auto=format&fit=crop',
            basePrice: 590,
            stock: 20,
            quantityPrices: [
                [4, 5, 400],
                [6, null, 350],
            ]
        );

        $products[] = $this->makeProduct(
            sku: 'KEY-001',
            name: 'Mechanical Keyboard',
            description: 'Tastiera meccanica RGB con layout compatto.',
            image: 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?q=80&w=1200&auto=format&fit=crop',
            basePrice: 12900,
            stock: 15,
            discountType: 'fixed',
            discountValue: 1500
        );

        $products[] = $this->makeProduct(
            sku: 'MOU-001',
            name: 'Gaming Mouse',
            description: 'Mouse ergonomico ad alta precisione per gaming e produttività.',
            image: 'https://images.unsplash.com/photo-1527814050087-3793815479db?q=80&w=1200&auto=format&fit=crop',
            basePrice: 5900,
            stock: 30
        );

        $products[] = $this->makeProduct(
            sku: 'LIM-001',
            name: 'Limited Edition Speaker',
            description: 'Prodotto con stock limitato per test della concorrenza.',
            image: 'https://images.unsplash.com/photo-1545454675-3531b543be5d?q=80&w=1200&auto=format&fit=crop',
            basePrice: 24900,
            stock: 1
        );

        $products[] = $this->makeProduct(
            sku: 'MON-001',
            name: '4K Monitor',
            description: 'Monitor 27 pollici 4K per lavoro creativo e sviluppo.',
            image: 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=1200&auto=format&fit=crop',
            basePrice: 34900,
            stock: 12,
            discountType: 'percentage',
            discountValue: 12
        );

        $products[] = $this->makeProduct(
            sku: 'LAP-001',
            name: 'Laptop Stand',
            description: 'Supporto in alluminio per notebook, stabile e minimal.',
            image: 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=1200&auto=format&fit=crop',
            basePrice: 4900,
            stock: 40,
            quantityPrices: [
                [3, 5, 4200],
                [6, null, 3900],
            ]
        );

        $products[] = $this->makeProduct(
            sku: 'MIC-001',
            name: 'USB Microphone',
            description: 'Microfono USB per streaming, podcast e call professionali.',
            image: 'https://images.unsplash.com/photo-1589903308904-1010c2294adc?q=80&w=1200&auto=format&fit=crop',
            basePrice: 10900,
            stock: 18
        );

        $products[] = $this->makeProduct(
            sku: 'WEB-001',
            name: 'Full HD Webcam',
            description: 'Webcam Full HD con autofocus e dual microphone.',
            image: 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?q=80&w=1200&auto=format&fit=crop',
            basePrice: 7900,
            stock: 25,
            discountType: 'fixed',
            discountValue: 1000
        );

        $products[] = $this->makeProduct(
            sku: 'CHA-001',
            name: 'Fast Charger 65W',
            description: 'Caricatore USB-C GaN compatto ad alta velocità.',
            image: 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?q=80&w=1200&auto=format&fit=crop',
            basePrice: 3900,
            stock: 60
        );

        $products[] = $this->makeProduct(
            sku: 'CAB-001',
            name: 'Braided USB-C Cable',
            description: 'Cavo intrecciato resistente per ricarica e trasferimento dati.',
            image: 'https://images.unsplash.com/photo-1616628182509-6d7a65b1b845?q=80&w=1200&auto=format&fit=crop',
            basePrice: 1290,
            stock: 90,
            quantityPrices: [
                [4, 5, 1000],
                [6, null, 850],
            ]
        );

        $products[] = $this->makeProduct(
            sku: 'SSD-001',
            name: 'Portable SSD 1TB',
            description: 'SSD portatile ad alte prestazioni per backup e lavoro in mobilità.',
            image: 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=1200&auto=format&fit=crop',
            basePrice: 11900,
            stock: 14,
            discountType: 'percentage',
            discountValue: 8
        );

        $products[] = $this->makeProduct(
            sku: 'TAB-001',
            name: 'Graphics Tablet',
            description: 'Tavoletta grafica per illustrazione, design e ritocco.',
            image: 'https://images.unsplash.com/photo-1587614382346-4ec70e388b28?q=80&w=1200&auto=format&fit=crop',
            basePrice: 15900,
            stock: 9
        );

        $products[] = $this->makeProduct(
            sku: 'HUB-001',
            name: 'USB-C Hub',
            description: 'Hub multiporta con HDMI, USB-A, USB-C e lettore SD.',
            image: 'https://images.unsplash.com/photo-1625842268584-8f3296236761?q=80&w=1200&auto=format&fit=crop',
            basePrice: 6900,
            stock: 28
        );

        $products[] = $this->makeProduct(
            sku: 'LAM-001',
            name: 'Desk Lamp',
            description: 'Lampada da scrivania LED con intensità regolabile.',
            image: 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1200&auto=format&fit=crop',
            basePrice: 5400,
            stock: 22,
            discountType: 'fixed',
            discountValue: 500
        );

        $products[] = $this->makeProduct(
            sku: 'PAD-001',
            name: 'XL Desk Mat',
            description: 'Desk mat extra-large per setup pulito e confortevole.',
            image: 'https://images.unsplash.com/photo-1616627451768-4f6e9d901609?q=80&w=1200&auto=format&fit=crop',
            basePrice: 2900,
            stock: 55,
            quantityPrices: [
                [4, 5, 2400],
                [6, null, 2200],
            ]
        );

        $products[] = $this->makeProduct(
            sku: 'PHO-001',
            name: 'Smartphone Gimbal',
            description: 'Stabilizzatore compatto per riprese fluide da smartphone.',
            image: 'https://images.unsplash.com/photo-1526570207772-784d36084510?q=80&w=1200&auto=format&fit=crop',
            basePrice: 9900,
            stock: 11
        );

        $products[] = $this->makeProduct(
            sku: 'BAG-001',
            name: 'Tech Backpack',
            description: 'Zaino capiente con scomparti dedicati per laptop e accessori.',
            image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1200&auto=format&fit=crop',
            basePrice: 8900,
            stock: 16,
            discountType: 'percentage',
            discountValue: 15
        );

        $products[] = $this->makeProduct(
            sku: 'AIR-001',
            name: 'Air Purifier Mini',
            description: 'Purificatore compatto per scrivania e piccoli ambienti.',
            image: 'https://images.unsplash.com/photo-1585771724684-38269d6639fd?q=80&w=1200&auto=format&fit=crop',
            basePrice: 13900,
            stock: 10
        );

        $products[] = $this->makeProduct(
            sku: 'SPK-001',
            name: 'Bluetooth Speaker',
            description: 'Speaker portatile resistente con audio bilanciato.',
            image: 'https://images.unsplash.com/photo-1507874457470-272b3c8d8ee2?q=80&w=1200&auto=format&fit=crop',
            basePrice: 7400,
            stock: 24,
            quantityPrices: [
                [4, 5, 6500],
                [6, null, 5900],
            ]
        );

        $products[] = $this->makeProduct(
            sku: 'NOT-001',
            name: 'Smart Notebook',
            description: 'Notebook riutilizzabile con scansione rapida su app.',
            image: 'https://images.unsplash.com/photo-1517842645767-c639042777db?q=80&w=1200&auto=format&fit=crop',
            basePrice: 3200,
            stock: 33
        );

        // correlati
        $this->relate($products, 'CAM-001', ['AUD-001', 'MIC-001', 'TAB-001']);
        $this->relate($products, 'AUD-001', ['CAM-001', 'MOU-001', 'SFK-404']); // ignorato se non esiste
        $this->relate($products, 'KEY-001', ['MOU-001', 'PAD-001', 'MON-001']);
        $this->relate($products, 'MON-001', ['LAP-001', 'HUB-001', 'KEY-001']);
        $this->relate($products, 'LAP-001', ['HUB-001', 'CHA-001', 'CAB-001']);
        $this->relate($products, 'MIC-001', ['CAM-001', 'WEB-001', 'SPK-001']);
        $this->relate($products, 'BAG-001', ['SSD-001', 'CHA-001', 'CAB-001']);
        $this->relate($products, 'PHO-001', ['SPK-001', 'AIR-001', 'NOT-001']);

        foreach ($products as $product) {
            $manager->persist($product);
        }

        $manager->flush();
    }

    private function makeProduct(
        string $sku,
        string $name,
        string $description,
        string $image,
        int $basePrice,
        int $stock,
        ?string $discountType = null,
        ?int $discountValue = null,
        array $quantityPrices = []
    ): Product {
        $product = (new Product())
            ->setSku($sku)
            ->setName($name)
            ->setDescription($description)
            ->setImage($image)
            ->setBasePrice($basePrice)
            ->setAvailableQuantity($stock)
            ->setDiscountType($discountType)
            ->setDiscountValue($discountValue);

        foreach ($quantityPrices as [$min, $max, $unitPrice]) {
            $product->addQuantityPrice(
                (new ProductQuantityPrice())
                    ->setMinQuantity($min)
                    ->setMaxQuantity($max)
                    ->setUnitPrice($unitPrice)
            );
        }

        return $product;
    }

    /**
     * @param Product[] $products
     * @param string[] $relatedSkus
     */
    private function relate(array $products, string $sku, array $relatedSkus): void
    {
        $index = [];

        foreach ($products as $product) {
            $index[$product->getSku()] = $product;
        }

        if (!isset($index[$sku])) {
            return;
        }

        foreach ($relatedSkus as $relatedSku) {
            if (isset($index[$relatedSku])) {
                $index[$sku]->addRelatedProduct($index[$relatedSku]);
            }
        }
    }
}
