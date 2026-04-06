<?php

namespace App\Controller;

use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EventRepository $eventRepository): Response
    {
        $now = new \DateTime();
        $upcomingEvents = $eventRepository->createQueryBuilder('e')
            ->where('e.dateEvent >= :now')
            ->setParameter('now', $now)
            ->orderBy('e.dateEvent', 'ASC')
            ->setMaxResults(6)
            ->getQuery()
            ->getResult();

        return $this->render('home/index.html.twig', [
            'upcomingEvents' => $upcomingEvents,
        ]);
    }
}
