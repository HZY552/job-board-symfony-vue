<?php

namespace App\ApiResource;

use App\Entity\Message;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;


class ApiMessages extends AbstractController
{
    private $entityManager;
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function get_messages(Security $security):JsonResponse
    {
        $user_email = $security->getUser()->getUserIdentifier();
        $user = $this->entityManager->getRepository(User::class)->findOneBy(["email"=>$user_email]);
        $messages = $this->entityManager->getRepository(Message::class)->findBy(["user_id"=>$user]);
        $data = [];
        foreach ($messages as $message){
            $data[] = [
                "id" => $message->getId(),
                "user" => $message->getUserId()->getUserIdentifier(),
                "companie" => $message->getCompanieId()->getUserIdentifier(),
                "objet" => $message->getObj(),
                "content" => $message->getContent(),
                "date"=>$message->getSendDate(),
                "type_sender"=>$message->isSendType(), // if false sender = user else = companies
                "is_delete_user"=>$message->isUserDelete(),
                "is_delete_companie"=>$message->isCompanieDelete(),
            ];
        }

        return new JsonResponse($data);
    }

    public function get_messageById(Request $request,Security $security):JsonResponse
    {
        $message = $this->entityManager->getRepository(Message::class)->findOneBy(["id"=>$request->get('id')]);
        $data = [
            "user" => $message->getUserId()->getUserIdentifier(),
            "companie" => $message->getCompanieId()->getUserIdentifier(),
            "objet" => $message->getObj(),
            "content" => $message->getContent(),
            "date"=>$message->getSendDate()->format("Y-m-d"),
        ];
        return new JsonResponse($data);
    }
}