<?php

namespace App\Controller;

use App\Entity\ForumPost;
use App\Entity\ForumReport;
use App\Form\ReportType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReportController extends AbstractController
{
    #[Route('/post/{id}/report', name: 'app_report', methods: ['GET', 'POST'])]
    public function new(ForumPost $post, Request $request, EntityManagerInterface $entityManager): Response
    {
        $report = new ForumReport();
        $form = $this->createForm(ReportType::class, $report);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $report->setPost($post);
            $report->setAuthor($this->getUser());

            $entityManager->persist($report);
            $entityManager->flush();

            $this->addFlash('success', 'Le signalement a été transmis aux modérateurs.');

            return $this->redirectToRoute('app_forum_show', ['id' => $post->getTopic()->getId()]);
        }

        return $this->render('report/new.html.twig', [
            'form' => $form,
            'post' => $post,
        ]);
    }
}
