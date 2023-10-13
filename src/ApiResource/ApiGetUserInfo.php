<?php

namespace App\ApiResource;

use App\Entity\User;
use App\Entity\UserProfile;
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

    public function get_user_profile(Security $security):JsonResponse
    {
        $user = $security->getUser();
        $user = $this->entityManager->getRepository(User::class)->findOneBy(["email"=>$user->getUserIdentifier()]);
        $user_pofile = $this->entityManager->getRepository(UserProfile::class)->findOneBy(["user_id"=>$user->getId()]);
        $data = [
            "username" => $user_pofile->getName(),
            "info_user" => $user_pofile->getInfoUser(),
            "cv_path" => $user_pofile->getCvPath(),
            "location" => $user_pofile->getLocation(),
        ];

        return new JsonResponse($data);
    }
}