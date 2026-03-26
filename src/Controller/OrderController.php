<?php

namespace App\Controller;

use App\Entity\Order;
use App\Repository\CustomerRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\PromotionRepository;
use App\Repository\StoreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
class OrderController extends AbstractController
{
    private function normalize(Order $order): array
    {
        return [
            'transaction_id' => (string) $order->getTransactionId(),
            'customer_id' => (string) $order->getCustomer()->getCustomerId(),
            'date' => $order->getDate()->format('Y-m-d'),
            'time' => $order->getTime()->format('H:i:s'),
            'product_id' => (string) $order->getProduct()->getProductId(),
            'quantity' => (string) $order->getQuantity(),
            'price' => $order->getPrice(),
            'payment_method' => $order->getPaymentMethod(),
            'channel' => $order->getChannel(),
            'store_id' => $order->getStore() ? (string) $order->getStore()->getStoreId() : '',
            'promotion_id' => $order->getPromotion() ? (string) $order->getPromotion()->getPromotionId() : '',
            'discount_amount' => $order->getDiscountAmount(),
        ];
    }

    #[Route('/orders', methods: ['GET'])]
    public function index(OrderRepository $repository): JsonResponse
    {
        return $this->json(array_map(fn(Order $o) => $this->normalize($o), $repository->findAll()));
    }

    #[Route('/orders/{id}', methods: ['GET'])]
    public function show(?Order $order): JsonResponse
    {
        if (!$order) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        return $this->json($this->normalize($order));
    }

    #[Route('/orders', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        CustomerRepository $customerRepository,
        ProductRepository $productRepository,
        StoreRepository $storeRepository,
        PromotionRepository $promotionRepository,
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $customer = $customerRepository->find($data['customer_id']);
        $product = $productRepository->find($data['product_id']);
        $store = !empty($data['store_id']) ? $storeRepository->find($data['store_id']) : null;
        $promotion = !empty($data['promotion_id']) ? $promotionRepository->find($data['promotion_id']) : null;

        if (!$customer || !$product) {
            return $this->json(['error' => 'Not Found', 'message' => 'Related resource not found'], 404);
        }

        $order = new Order();
        $order->setCustomer($customer);
        $order->setDate(new \DateTime($data['date']));
        $order->setTime(new \DateTime($data['time']));
        $order->setProduct($product);
        $order->setQuantity((int) $data['quantity']);
        $order->setPrice((string) $data['price']);
        $order->setPaymentMethod($data['payment_method']);
        $order->setChannel($data['channel']);
        $order->setStore($store);
        $order->setPromotion($promotion);
        $order->setDiscountAmount((string) ($data['discount_amount'] ?? 0));

        $em->persist($order);
        $em->flush();

        return $this->json($this->normalize($order), 201);
    }

    #[Route('/orders/{id}', methods: ['PUT'])]
    public function update(
        ?Order $order,
        Request $request,
        EntityManagerInterface $em,
        StoreRepository $storeRepository,
        PromotionRepository $promotionRepository,
    ): JsonResponse {
        if (!$order) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['date'])) $order->setDate(new \DateTime($data['date']));
        if (isset($data['time'])) $order->setTime(new \DateTime($data['time']));
        if (isset($data['quantity'])) $order->setQuantity((int) $data['quantity']);
        if (isset($data['price'])) $order->setPrice((string) $data['price']);
        if (isset($data['payment_method'])) $order->setPaymentMethod($data['payment_method']);
        if (isset($data['channel'])) $order->setChannel($data['channel']);
        if (array_key_exists('store_id', $data)) $order->setStore(!empty($data['store_id']) ? $storeRepository->find($data['store_id']) : null);
        if (array_key_exists('promotion_id', $data)) $order->setPromotion(!empty($data['promotion_id']) ? $promotionRepository->find($data['promotion_id']) : null);
        if (isset($data['discount_amount'])) $order->setDiscountAmount((string) $data['discount_amount']);

        $em->flush();

        return $this->json($this->normalize($order));
    }

    #[Route('/orders/{id}', methods: ['DELETE'])]
    public function delete(?Order $order, EntityManagerInterface $em): JsonResponse
    {
        if (!$order) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        $em->remove($order);
        $em->flush();

        return $this->json(null, 204);
    }

    #[Route('/customers/{customer_id}/orders', methods: ['GET'])]
    public function ordersByCustomer(int $customer_id, OrderRepository $repository): JsonResponse
    {
        $orders = $repository->findBy(['customer' => $customer_id]);
        return $this->json(array_map(fn(Order $o) => $this->normalize($o), $orders));
    }

    #[Route('/products/{product_id}/orders', methods: ['GET'])]
    public function ordersByProduct(int $product_id, OrderRepository $repository): JsonResponse
    {
        $orders = $repository->findBy(['product' => $product_id]);
        return $this->json(array_map(fn(Order $o) => $this->normalize($o), $orders));
    }
}
