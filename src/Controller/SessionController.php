<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class SessionController extends AbstractController
{
    #[Route('/api/v1/reset', methods: ['POST'])]
    public function reset(EntityManagerInterface $em): JsonResponse
    {
        $connection = $em->getConnection();
        $connection->executeStatement('DELETE FROM `orders`');

        return $this->json(['message' => 'Session data reset successfully']);
    }
}
