<?php

namespace App\ApiResource;


use ApiPlatform\Metadata\ApiResource;
use App\Entity\Advertisements;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

#[ApiResource]
class ApiRecherches extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function get_job(Request $request):JsonResponse
    {
        $key = $request->get("key");
        $advertisements = $this->entityManager->getRepository(Advertisements::class);
        $res = $advertisements->get_job_byNameAndCategory($key);
        $data = [];
        foreach ($res as $r){
            $data[] = [
                "id"=>$r->getId(),
                "type_contrat"=>$r->getTypeContrat(),
                "public_date"=>$r->getPublicDate()->format("Y-m-d"),
                "salary"=>$r->getSalary(),
                "job_name"=>$r->getNameJob()
            ];
        }

        return new JsonResponse($data);
    }

}