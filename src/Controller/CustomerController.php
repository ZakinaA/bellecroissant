<?php

namespace App\Controller;

use App\Entity\Customer;
use App\Repository\CustomerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/customers')]
class CustomerController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(CustomerRepository $repository): JsonResponse
    {
        $customers = $repository->findAll();

        return $this->json(array_map(fn(Customer $c) => [
            'customer_id' => (string) $c->getCustomerId(),
            'first_name' => $c->getFirstName(),
            'last_name' => $c->getLastName(),
            'age' => $c->getAge() !== null ? (string) $c->getAge() : null,
            'gender' => $c->getGender(),
            'postal_code' => $c->getPostalCode(),
            'email' => $c->getEmail(),
            'phone_number' => $c->getPhoneNumber(),
            'membership_status' => $c->getMembershipStatus(),
            'join_date' => $c->getJoinDate()?->format('n/j/Y'),
            'last_purchase_date' => $c->getLastPurchaseDate()?->format('n/j/Y') ?? '',
            'total_spending' => $c->getTotalSpending(),
            'average_order_value' => $c->getAverageOrderValue(),
            'frequency' => (string) $c->getFrequency(),
            'preferred_category' => $c->getPreferredCategory() ?? '',
            'churned' => $c->isChurned() ? 'TRUE' : 'FALSE',
        ], $customers));
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(?Customer $customer): JsonResponse
    {
        if (!$customer) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        return $this->json([
            'customer_id' => (string) $customer->getCustomerId(),
            'first_name' => $customer->getFirstName(),
            'last_name' => $customer->getLastName(),
            'age' => $customer->getAge() !== null ? (string) $customer->getAge() : null,
            'gender' => $customer->getGender(),
            'postal_code' => $customer->getPostalCode(),
            'email' => $customer->getEmail(),
            'phone_number' => $customer->getPhoneNumber(),
            'membership_status' => $customer->getMembershipStatus(),
            'join_date' => $customer->getJoinDate()?->format('n/j/Y'),
            'last_purchase_date' => $customer->getLastPurchaseDate()?->format('n/j/Y') ?? '',
            'total_spending' => $customer->getTotalSpending(),
            'average_order_value' => $customer->getAverageOrderValue(),
            'frequency' => (string) $customer->getFrequency(),
            'preferred_category' => $customer->getPreferredCategory() ?? '',
            'churned' => $customer->isChurned() ? 'TRUE' : 'FALSE',
        ]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $customer = new Customer();
        $customer->setFirstName($data['first_name']);
        $customer->setLastName($data['last_name']);
        $customer->setEmail($data['email'] ?? null);
        $customer->setAge(isset($data['age']) ? (int)$data['age'] : null);
        $customer->setGender($data['gender'] ?? null);
        $customer->setPostalCode($data['postal_code'] ?? null);
        $customer->setPhoneNumber($data['phone_number'] ?? null);
        $customer->setMembershipStatus($data['membership_status'] ?? 'Basic');
        $customer->setJoinDate(new \DateTime('now'));

        $em->persist($customer);
        $em->flush();

        return $this->json([
            'customer_id' => (string) $customer->getCustomerId(),
            'first_name' => $customer->getFirstName(),
            'last_name' => $customer->getLastName(),
            'age' => $customer->getAge() !== null ? (string) $customer->getAge() : null,
            'gender' => $customer->getGender(),
            'postal_code' => $customer->getPostalCode(),
            'email' => $customer->getEmail(),
            'phone_number' => $customer->getPhoneNumber(),
            'membership_status' => $customer->getMembershipStatus(),
            'join_date' => $customer->getJoinDate()?->format('n/j/Y'),
            'last_purchase_date' => '',
            'total_spending' => '0',
            'average_order_value' => '0',
            'frequency' => '0',
            'preferred_category' => '',
            'churned' => 'FALSE',
        ], 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(?Customer $customer, Request $request, EntityManagerInterface $em): JsonResponse
    {
        if (!$customer) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['first_name'])) $customer->setFirstName($data['first_name']);
        if (isset($data['last_name'])) $customer->setLastName($data['last_name']);
        if (array_key_exists('email', $data)) $customer->setEmail($data['email']);
        if (isset($data['age'])) $customer->setAge((int) $data['age']);
        if (array_key_exists('gender', $data)) $customer->setGender($data['gender']);
        if (array_key_exists('postal_code', $data)) $customer->setPostalCode($data['postal_code']);
        if (array_key_exists('phone_number', $data)) $customer->setPhoneNumber($data['phone_number']);
        if (isset($data['membership_status'])) $customer->setMembershipStatus($data['membership_status']);
        if (isset($data['preferred_category'])) $customer->setPreferredCategory($data['preferred_category']);
        if (isset($data['churned'])) $customer->setChurned($data['churned'] === 'TRUE');

        $em->flush();

        return $this->json([
            'customer_id' => (string) $customer->getCustomerId(),
            'first_name' => $customer->getFirstName(),
            'last_name' => $customer->getLastName(),
            'age' => $customer->getAge() !== null ? (string) $customer->getAge() : null,
            'gender' => $customer->getGender(),
            'postal_code' => $customer->getPostalCode(),
            'email' => $customer->getEmail(),
            'phone_number' => $customer->getPhoneNumber(),
            'membership_status' => $customer->getMembershipStatus(),
            'join_date' => $customer->getJoinDate()?->format('n/j/Y'),
            'last_purchase_date' => $customer->getLastPurchaseDate()?->format('n/j/Y') ?? '',
            'total_spending' => $customer->getTotalSpending(),
            'average_order_value' => $customer->getAverageOrderValue(),
            'frequency' => (string) $customer->getFrequency(),
            'preferred_category' => $customer->getPreferredCategory() ?? '',
            'churned' => $customer->isChurned() ? 'TRUE' : 'FALSE',
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(?Customer $customer, EntityManagerInterface $em): JsonResponse
    {
        if (!$customer) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        $em->remove($customer);
        $em->flush();

        return $this->json(null, 204);
    }
}
