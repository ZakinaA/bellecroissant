<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Table(name: 'products')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'product_id')]
    private ?int $productId = null;

    #[ORM\Column(name: 'product_name', length: 150)]
    private string $productName;

    #[ORM\Column(length: 50)]
    private string $category;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $ingredients = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $price;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $cost;

    #[ORM\Column(type: 'boolean')]
    private bool $seasonal = false;

    #[ORM\Column(type: 'boolean')]
    private bool $active = true;

    #[ORM\Column(name: 'introduction_date', type: 'date', nullable: true)]
    private ?\DateTimeInterface $introductionDate = null;

    public function getProductId(): ?int { return $this->productId; }
    public function getProductName(): string { return $this->productName; }
    public function setProductName(string $productName): static { $this->productName = $productName; return $this; }
    public function getCategory(): string { return $this->category; }
    public function setCategory(string $category): static { $this->category = $category; return $this; }
    public function getIngredients(): ?string { return $this->ingredients; }
    public function setIngredients(?string $ingredients): static { $this->ingredients = $ingredients; return $this; }
    public function getPrice(): string { return $this->price; }
    public function setPrice(string $price): static { $this->price = $price; return $this; }
    public function getCost(): string { return $this->cost; }
    public function setCost(string $cost): static { $this->cost = $cost; return $this; }
    public function isSeasonal(): bool { return $this->seasonal; }
    public function setSeasonal(bool $seasonal): static { $this->seasonal = $seasonal; return $this; }
    public function isActive(): bool { return $this->active; }
    public function setActive(bool $active): static { $this->active = $active; return $this; }
    public function getIntroductionDate(): ?\DateTimeInterface { return $this->introductionDate; }
    public function setIntroductionDate(?\DateTimeInterface $introductionDate): static { $this->introductionDate = $introductionDate; return $this; }
}
