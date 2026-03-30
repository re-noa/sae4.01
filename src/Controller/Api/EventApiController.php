<?php

namespace App\Controller\Api;

use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class EventApiController extends AbstractController
{
    #[Route('/events', name: 'api_events_list', methods: ['GET'])]
    public function list(EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findAll();

        return $this->json($events, 200, [], ['groups' => 'api_events_read']);
    }
}
