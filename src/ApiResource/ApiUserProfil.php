<?php

namespace App\ApiResource;

use App\Entity\UserProfile;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsController;
#[AsController]
class ApiUserProfil extends AbstractController
{
    private $entityManager;
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function get_profile(Request $request): JsonResponse
    {
        $request_key = $request ->get("id");

        $categories = $this -> entityManager->getRepository(UserProfile::class);
        $res = $categories -> findProfilbyKey($request_key);
        $data = [] ;
        foreach ($res as $r){
            $data[] = [
                "id" => $r ->getId()
            ];
        }
        return new JsonResponse($data);
    }
}