<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\Advertisements;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use function Symfony\Component\Clock\now;

#[ApiResource]
class ApiAdvertisemants extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager){
        $this->entityManager = $entityManager;
    }

    public function get_ad(Security $security):JsonResponse
    {
        $user = $security->getUser();
        $ads = $this->entityManager->getRepository(Advertisements::class)->findBy(["companie_id"=>$user]);
        $data = [];
        foreach ($ads as $a){
            $data[] = [
                "id"=>$a->getId(),
                "description"=>$a->getDescription(),
                "name_job"=>$a->getNameJob(),
                "public_date"=>$a->getPublicDate(),
                "type_contrat"=>$a->getTypeContrat(),
            ];
        }

        return new JsonResponse($data);
    }

    public function get_ad_byid(Request $request):JsonResponse
    {
        $id = $request->get("id");
        $ad = $this->entityManager->getRepository(Advertisements::class)->findOneBy(["id"=>$id]);
        $date = [
            "id"=>$ad->getId(),
            "description"=>$ad->getDescription(),
            "start_date"=>$ad->getStartDate()->format("Y-m-d"),
            "end_date"=>$ad->getEndDate()->format("Y-m-d"),
            "type_contrat"=>$ad->getTypeContrat(),
            "type_job"=>$ad->getTypeJob(),
            "salary"=>$ad->getSalary(),
            "work_time"=>$ad->getWorkTime(),
            "public_date"=>$ad->getPublicDate()->format("Y-m-d"),
            "name_job"=>$ad->getNameJob()
        ];
        return new JsonResponse($date);
    }
    public function create_ad(Security $security,Request $request):JsonResponse
    {
        $user = $security->getUser();
        $post_data = $request->getContent();
        $data = json_decode($post_data,true);
        $start_date = $data["start_date"];
        $end_date = $data["end_date"];
        $type_contrat = $data["type_contrat"];
        $type_job = $data["type_job"];
        $salary = $data["salary"];
        $work_time = $data["work_time"];
        $description = $data["description"];
        $job_name = $data["job_name"];

        $ad = new Advertisements();
        $ad->setCompanieId($user);
        $ad->setDescription($description);
        $ad->setStartDate(new \DateTime($start_date));
        $ad->setEndDate(new \DateTime($end_date));
        $ad->setSalary($salary);
        $ad->setTypeContrat($type_contrat);
        $ad->setTypeJob($type_job);
        $ad->setWorkTime($work_time);
        $ad->setPublicDate(new \DateTime('now'));
        $ad->setNameJob($job_name);


        $this->entityManager->persist($ad);
        $this->entityManager->flush();

        $data = [
            "message" => true
        ];

        return new JsonResponse($data);
    }
}