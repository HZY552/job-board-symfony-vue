<?php

namespace App\ApiResource;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use \Symfony\Component\Routing\Annotation\Route;

class ApiRegisterController extends AbstractController
{
    private $entityManager;
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route(path: '/api/register',name: 'app_api_register',methods: ["POST"])]
    public function register(Request $request): JsonResponse
    {
        $post_data = $request->getContent();
        $data = json_decode($post_data,true);
        $email = $data["email"];
        $password = $data["password"];
        $password_confirm = $data["password_confirm"];
        $isUserExists = $this->check_user($email);

        if (!$isUserExists){
            if (!empty($email)){

            }
        }else{

        }

        return new JsonResponse("test register");
    }

    private function check_user($email):bool
    {
        $user = $this->entityManager->getRepository(User::class)->findBy(["email"=>$email]);

        return !empty($user);
    }
}