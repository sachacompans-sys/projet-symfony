<?php

namespace App\Controller;

use App\Entity\Game;
use App\Entity\Review;
use App\Entity\User;
use App\Entity\Backlog;
use App\Form\BacklogType;
use App\Repository\BacklogRepository;
use App\Form\GameFormType;
use App\Form\ReviewType;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class GameController extends AbstractController
{
    #[Route('/catalogue', name: 'app_game_index', methods: ['GET'])]
    public function index(GameRepository $gameRepository): Response
    {
        return $this->render('game/index.html.twig', [
            'games' => $gameRepository->findAllWithCategory(),
        ]);
    }

    #[Route('/catalogue/{id}', name: 'app_game_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function show(
        Game $game,
        Request $request,
        EntityManagerInterface $em,
        BacklogRepository $backlogRepo
    ): Response {
        $review = new Review();
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->denyAccessUnlessGranted('ROLE_USER');

            /** @var User $user */
            $user = $this->getUser();

            $review->setGame($game);
            $review->setAuthor($user);
            $review->setCreatedAt(new \DateTimeImmutable());

            $em->persist($review);
            $em->flush();

            $this->addFlash('success', 'Votre avis a bien été publié.');

            return $this->redirectToRoute('app_game_show', ['id' => $game->getId()], Response::HTTP_SEE_OTHER);
        }

        $backlog = $this->getUser()
            ? ($backlogRepo->findOneBy(['owner' => $this->getUser(), 'game' => $game]) ?? new Backlog())
            : new Backlog();

        $backlogForm = $this->createForm(BacklogType::class, $backlog, [
            'action' => $this->generateUrl('app_backlog_add', ['id' => $game->getId()]),
        ]);

        return $this->render('game/show.html.twig', [
            'game' => $game,
            'reviewForm' => $form,
            'backlogForm' => $backlogForm,
            'inBacklog' => $backlog->getId() !== null,
        ]);
    }

    #[Route('/api/catalogue', name: 'api_game_list', methods: ['GET'])]
    public function ping(): JsonResponse
    {
        return $this->json([
            'genre' => 'fps',
            'année' => '2026',
        ]);
    }

    #[Route('/catalogue/nouveau', name: 'app_game_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $game = new Game();
        $form = $this->createForm(GameFormType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($game);
            $em->flush();
            $this->addFlash('success', 'Le jeu a bien été créé.');
            return $this->redirectToRoute('app_game_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('game/new.html.twig', ['form' => $form]);
    }

    #[Route('/catalogue/{id}/modifier', name: 'app_game_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Game $game, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(GameFormType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Les modifications ont été enregistrées.');

            return $this->redirectToRoute('app_game_show', ['id' => $game->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('game/edit.html.twig', [
            'game' => $game,
            'form' => $form,
        ]);
    }

    #[Route(
        '/catalogue/{id}/supprimer',
        name: 'app_game_delete',
        requirements: ['id' => '\d+'],
        methods: ['POST']
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(
        Game $game,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $token = $request->getPayload()->getString('_token');
        if ($this->isCsrfTokenValid('delete' . $game->getId(), $token)) {
            $em->remove($game);
            $em->flush();
            $this->addFlash('warning', 'Jeu supprimé.');
        }
        return $this->redirectToRoute(
            'app_game_index',
            [],
            Response::HTTP_SEE_OTHER
        );
    }
}
