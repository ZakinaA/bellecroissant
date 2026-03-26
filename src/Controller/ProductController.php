<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/products')]
class ProductController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(ProductRepository $repository): JsonResponse
    {
        $products = $repository->findAll();

        return $this->json(array_map(fn(Product $p) => [
            'product_id' => (string) $p->getProductId(),
            'product_name' => $p->getProductName(),
            'category' => $p->getCategory(),
            'price' => $p->getPrice(),
            'cost' => $p->getCost(),
            'ingredients' => $p->getIngredients(),
            'seasonal' => $p->isSeasonal() ? 'TRUE' : 'FALSE',
            'active' => $p->isActive() ? 'TRUE' : 'FALSE',
        ], $products));
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(?Product $product): JsonResponse
    {
        if (!$product) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        return $this->json([
            'product_id' => (string) $product->getProductId(),
            'product_name' => $product->getProductName(),
            'category' => $product->getCategory(),
            'price' => $product->getPrice(),
            'cost' => $product->getCost(),
            'ingredients' => $product->getIngredients(),
            'seasonal' => $product->isSeasonal() ? 'TRUE' : 'FALSE',
            'active' => $product->isActive() ? 'TRUE' : 'FALSE',
        ]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $product = new Product();
        $product->setProductName($data['product_name']);
        $product->setCategory($data['category']);
        $product->setPrice((string) $data['price']);
        $product->setCost((string) $data['cost']);
        $product->setIngredients($data['ingredients'] ?? null);
        $product->setSeasonal(($data['seasonal'] ?? 'FALSE') === 'TRUE');
        $product->setActive(($data['active'] ?? 'TRUE') === 'TRUE');

        $em->persist($product);
        $em->flush();

        return $this->json([
            'product_id' => (string) $product->getProductId(),
            'product_name' => $product->getProductName(),
            'category' => $product->getCategory(),
            'price' => $product->getPrice(),
            'cost' => $product->getCost(),
            'ingredients' => $product->getIngredients(),
            'seasonal' => $product->isSeasonal() ? 'TRUE' : 'FALSE',
            'active' => $product->isActive() ? 'TRUE' : 'FALSE',
        ], 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(?Product $product, Request $request, EntityManagerInterface $em): JsonResponse
    {
        if (!$product) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['product_name'])) $product->setProductName($data['product_name']);
        if (isset($data['category'])) $product->setCategory($data['category']);
        if (isset($data['price'])) $product->setPrice((string) $data['price']);
        if (isset($data['cost'])) $product->setCost((string) $data['cost']);
        if (array_key_exists('ingredients', $data)) $product->setIngredients($data['ingredients']);
        if (isset($data['seasonal'])) $product->setSeasonal($data['seasonal'] === 'TRUE');
        if (isset($data['active'])) $product->setActive($data['active'] === 'TRUE');

        $em->flush();

        return $this->json([
            'product_id' => (string) $product->getProductId(),
            'product_name' => $product->getProductName(),
            'category' => $product->getCategory(),
            'price' => $product->getPrice(),
            'cost' => $product->getCost(),
            'ingredients' => $product->getIngredients(),
            'seasonal' => $product->isSeasonal() ? 'TRUE' : 'FALSE',
            'active' => $product->isActive() ? 'TRUE' : 'FALSE',
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(?Product $product, EntityManagerInterface $em): JsonResponse
    {
        if (!$product) {
            return $this->json(['error' => 'Not Found', 'message' => 'The requested resource was not found'], 404);
        }

        $em->remove($product);
        $em->flush();

        return $this->json(null, 204);
    }
}
