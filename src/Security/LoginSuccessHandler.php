<?php

namespace App\Security;

use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;
use Symfony\Component\Uid\Uuid;

final class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(
        private readonly JWTTokenManagerInterface $jwtManager,
    ) {
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token): ?JsonResponse
    {
        $user = $token->getUser();
        $sessionId = Uuid::v4()->toRfc4122();

        $accessToken = $this->jwtManager->createFromPayload($user, [
            'sid' => $sessionId,
        ]);

        return new JsonResponse([
            'access_token' => $accessToken,
            'session_id' => $sessionId,
        ]);
    }
}
