<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
;

use App\Entity\Advertisements;
use App\Entity\User;
use App\Entity\UserProfile;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

#[ApiResource]
class ApiCandidatesCompanies extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager){
        $this->entityManager = $entityManager;
    }

    public function get_candidates_user(Security $security):JsonResponse
    {
        $user_email = $security->getUser()->getUserIdentifier();
        $user = $this->entityManager->getRepository(User::class)->findOneBy(["email"=>$user_email]);
        $ads = $this->entityManager->getRepository(Advertisements::class)->findBy(["companie_id"=>$user]);
        $data = [];
        foreach ($ads as $ad){
            $candidate_array = [];
            foreach ($ad->getUserCandidate() as $candidate){
                $profile_id = $candidate->getId();
                $user_id = $candidate->getUserId();
                $candidate_array[] = [
                    "profile_id" => $profile_id,
                    "email"=>$this->entityManager->getRepository(User::class)->findOneBy(["id"=>$user_id])->getUserIdentifier()
                ];
            }
            $data[] = [
                "ad_name" => $ad->getNameJob(),
                "user_profile" => $candidate_array,
            ];
        }

        return new JsonResponse($data);
    }
}