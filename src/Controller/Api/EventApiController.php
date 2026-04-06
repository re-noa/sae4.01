<?php

namespace App\Controller\Api;

use App\Entity\Event;
use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class EventApiController extends AbstractController
{
    #[Route('/events', name: 'api_events_list', methods: ['GET'])]
    public function list(Request $request, EventRepository $eventRepository): Response
    {
        $search = $request->query->get('search', '');
        $type = $request->query->get('type');
        $page = max(1, $request->query->getInt('page', 1));
        $limit = max(1, $request->query->getInt('limit', 10));
        $isUpcoming = $request->query->getBoolean('upcoming', true);
        $tagIds = $request->query->all('tags');

        $paginator = $eventRepository->findByFilters($search, $type, $isUpcoming, $tagIds, $page, $limit);

        $totalItems = count($paginator);
        $totalPages = (int) ceil($totalItems / $limit);

        $responseData = [
            'data' => iterator_to_array($paginator),
            'meta' => [
                'current_page' => $page,
                'limit' => $limit,
                'total_items' => $totalItems,
                'total_pages' => $totalPages,
            ],
        ];

        return $this->json($responseData, 200, [], ['groups' => 'api_events_read']);
    }

    #[Route('/events/{id}/participants', name: 'api_events_participants', methods: ['GET'])]
    public function participants(Event $event): Response
    {
        $registrations = $event->getRegistrations();

        return $this->json($registrations, 200, [], ['groups' => 'api_participants_read']);
    }
}
