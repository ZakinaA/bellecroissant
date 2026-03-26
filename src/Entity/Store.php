<?php

namespace App\Entity;

use App\Repository\StoreRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StoreRepository::class)]
#[ORM\Table(name: 'stores')]
class Store
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'store_id')]
    private ?int $storeId = null;

    #[ORM\Column(name: 'store_name', length: 150)]
    private string $storeName;

    public function getStoreId(): ?int { return $this->storeId; }
    public function getStoreName(): string { return $this->storeName; }
    public function setStoreName(string $storeName): static { $this->storeName = $storeName; return $this; }
}
