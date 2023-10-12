<?php

namespace App\ApiResource;

use App\Entity\CompanieCategories;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
class ApiCompanieCategorie extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function get_categorie(Request $request): JsonResponse
    {
        $key = $request->get('key');

        $categorie = $this->entityManager->getRepository(CompanieCategories::class);
        $res = $categorie->findBy(["name"=>$key]);

        $data = [
            "id" => $res[0]->getId(),
            "name" => $res[0]->getName()
        ];

        return new JsonResponse($data);
    }
}