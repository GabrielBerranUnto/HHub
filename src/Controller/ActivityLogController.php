<?php

namespace App\Controller;

use App\Repository\ActivityLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/activity-log')]
#[IsGranted('ROLE_ADMIN')]
class ActivityLogController extends AbstractController
{
    #[Route('', name: 'activity_log_index', methods: ['GET'])]
    public function index(ActivityLogRepository $repo): Response
    {
        return $this->render('activity_log/index.html.twig', [
            'logs' => $repo->findBy([], ['createdAt' => 'DESC']),
        ]);
    }
}
