<?php

namespace App\Entity;

use App\Repository\CustomerRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CustomerRepository::class)]
#[ORM\Table(name: 'customers')]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'customer_id')]
    private ?int $customerId = null;

    #[ORM\Column(name: 'first_name', length: 100)]
    private string $firstName;

    #[ORM\Column(name: 'last_name', length: 100)]
    private string $lastName;

    #[ORM\Column(nullable: true)]
    private ?int $age = null;

    #[ORM\Column(length: 1, nullable: true)]
    private ?string $gender = null;

    #[ORM\Column(name: 'postal_code', length: 20, nullable: true)]
    private ?string $postalCode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'phone_number', length: 50, nullable: true)]
    private ?string $phoneNumber = null;

    #[ORM\Column(name: 'membership_status', length: 20)]
    private string $membershipStatus = 'Basic';

    #[ORM\Column(name: 'join_date', type: 'date', nullable: true)]
    private ?\DateTimeInterface $joinDate = null;

    #[ORM\Column(name: 'last_purchase_date', type: 'date', nullable: true)]
    private ?\DateTimeInterface $lastPurchaseDate = null;

    #[ORM\Column(name: 'total_spending', type: 'decimal', precision: 12, scale: 2)]
    private string $totalSpending = '0.00';

    #[ORM\Column(name: 'average_order_value', type: 'decimal', precision: 12, scale: 2)]
    private string $averageOrderValue = '0.00';

    #[ORM\Column]
    private int $frequency = 0;

    #[ORM\Column(name: 'preferred_category', length: 50, nullable: true)]
    private ?string $preferredCategory = null;

    #[ORM\Column(type: 'boolean')]
    private bool $churned = false;

    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): static
    {
        $this->age = $age;
        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(?string $gender): static
    {
        $this->gender = $gender;
        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): static
    {
        $this->postalCode = $postalCode;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(?string $phoneNumber): static
    {
        $this->phoneNumber = $phoneNumber;
        return $this;
    }

    public function getMembershipStatus(): string
    {
        return $this->membershipStatus;
    }

    public function setMembershipStatus(string $membershipStatus): static
    {
        $this->membershipStatus = $membershipStatus;
        return $this;
    }

    public function getJoinDate(): ?\DateTimeInterface
    {
        return $this->joinDate;
    }

    public function setJoinDate(?\DateTimeInterface $joinDate): static
    {
        $this->joinDate = $joinDate;
        return $this;
    }

    public function getLastPurchaseDate(): ?\DateTimeInterface
    {
        return $this->lastPurchaseDate;
    }

    public function setLastPurchaseDate(?\DateTimeInterface $lastPurchaseDate): static
    {
        $this->lastPurchaseDate = $lastPurchaseDate;
        return $this;
    }

    public function getTotalSpending(): string
    {
        return $this->totalSpending;
    }

    public function setTotalSpending(string $totalSpending): static
    {
        $this->totalSpending = $totalSpending;
        return $this;
    }

    public function getAverageOrderValue(): string
    {
        return $this->averageOrderValue;
    }

    public function setAverageOrderValue(string $averageOrderValue): static
    {
        $this->averageOrderValue = $averageOrderValue;
        return $this;
    }

    public function getFrequency(): int
    {
        return $this->frequency;
    }

    public function setFrequency(int $frequency): static
    {
        $this->frequency = $frequency;
        return $this;
    }

    public function getPreferredCategory(): ?string
    {
        return $this->preferredCategory;
    }

    public function setPreferredCategory(?string $preferredCategory): static
    {
        $this->preferredCategory = $preferredCategory;
        return $this;
    }

    public function isChurned(): bool
    {
        return $this->churned;
    }

    public function setChurned(bool $churned): static
    {
        $this->churned = $churned;
        return $this;
    }
}
