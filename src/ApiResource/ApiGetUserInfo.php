<?php

namespace App\ApiResource;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
class ApiGetUserInfo extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function get_user(Security $security): JsonResponse
    {

        $user = $security->getUser();
        if (!empty($user)){
            $data = [
                "user_email" => $user->getUserIdentifier(),
                "user_role" => $user->getRoles(),
            ];
        }else{
            $data = [
                "user_email" => '',
            ];
        }

        return new JsonResponse($data);
    }
}