<?php

namespace App\Controller;

use App\Entity\ForumCategory;
use App\Entity\ForumPost;
use App\Entity\ForumTopic;
use App\Entity\Member;
use App\Form\ForumPostType;
use App\Form\ForumTopicType;
use App\Repository\ForumCategoryRepository;
use App\Repository\ForumTopicRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserInterface;

#[Route('/forum')]
class ForumController extends AbstractController
{
    #[Route('/', name: 'app_forum_index')]
    public function index(Request $request, ForumTopicRepository $repo, ForumCategoryRepository $catRepo): Response
    {
        $categoryId = $request->query->get('category');

        $topics = $repo->findByCategory($categoryId);
        $categories = $catRepo->findAll();

        return $this->render('forum/index.html.twig', [
            'topics' => $topics,
            'categories' => $categories,
            'currentCategory' => $categoryId,
        ]);
    }

    #[Route('/category/{id}', name: 'app_forum_category_show', methods: ['GET'])]
    public function showCategory(ForumCategory $category, ForumTopicRepository $topicRepo): Response
    {
        $topics = $topicRepo->findBy(['category' => $category]);

        return $this->render('forum/category.html.twig', [
            'category' => $category,
            'topics' => $topics,
        ]);
    }

    #[Route('/new', name: 'app_forum_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $topic = new ForumTopic();
        $form = $this->createForm(ForumTopicType::class, $topic);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $topic->setAuthor($this->getUser());
            $entityManager->persist($topic);
            $entityManager->flush();

            return $this->redirectToRoute('app_forum_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('forum/new.html.twig', [
            'topic' => $topic,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_forum_show', methods: ['GET', 'POST'])]
    public function show(Request $request, ForumTopic $topic, EntityManagerInterface $entityManager): Response
    {
        $post = new ForumPost();
        $form = $this->createForm(ForumPostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $post->setAuthor($this->getUser());
            $post->setTopic($topic);
            $entityManager->persist($post);
            $entityManager->flush();

            return $this->redirectToRoute('app_forum_show', ['id' => $topic->getId()], Response::HTTP_SEE_OTHER);
        }

        $isOrganiser = $this->isEventOrganiser($topic);

        return $this->render('forum/show.html.twig', [
            'topic' => $topic,
            'form' => $form,
            'isOrganiser' => $isOrganiser,
        ]);
    }

    #[Route('/post/{id}/delete', name: 'app_forum_post_delete', methods: ['POST'])]
    public function deletePost(ForumPost $post, EntityManagerInterface $entityManager): Response
    {
        $topic = $post->getTopic();
        
        if (!$this->isEventOrganiser($topic)) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à supprimer ce message.');
        }

        $entityManager->remove($post);
        $entityManager->flush();

        $this->addFlash('success', 'Message supprimé avec succès.');

        return $this->redirectToRoute('app_forum_show', ['id' => $topic->getId()]);
    }

    #[Route('/topic/{id}/delete', name: 'app_forum_topic_delete', methods: ['POST'])]
    public function deleteTopic(ForumTopic $topic, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isEventOrganiser($topic)) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à supprimer ce sujet.');
        }

        $event = $topic->getEvent();
        if ($event) {
            $event->setForum(null);
        }

        $entityManager->remove($topic);
        $entityManager->flush();

        $this->addFlash('success', 'Sujet supprimé avec succès.');

        return $this->redirectToRoute('app_forum_index');
    }

    private function isEventOrganiser(ForumTopic $topic): bool
    {
        $user = $this->getUser();
        if (!$user instanceof Member) {
            return false;
        }

        $event = $topic->getEvent();
        if (!$event) {
            return false;
        }

        return $event->getOrganiser() === $user;
    }
}
