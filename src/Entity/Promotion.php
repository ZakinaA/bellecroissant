<?php

namespace App\Entity;

use App\Repository\PromotionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PromotionRepository::class)]
#[ORM\Table(name: 'promotions')]
class Promotion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'promotion_id')]
    private ?int $promotionId = null;

    #[ORM\Column(name: 'promotion_name', length: 150)]
    private string $promotionName;

    public function getPromotionId(): ?int { return $this->promotionId; }
    public function getPromotionName(): string { return $this->promotionName; }
    public function setPromotionName(string $promotionName): static { $this->promotionName = $promotionName; return $this; }
}
