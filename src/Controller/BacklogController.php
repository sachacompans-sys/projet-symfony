<?php

namespace App\Controller;

use App\Entity\Backlog;
use App\Entity\Game;
use App\Entity\User;
use App\Form\BacklogType;
use App\Repository\BacklogRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/mon-backlog')]
#[IsGranted('ROLE_USER')]
final class BacklogController extends AbstractController
{
    #[Route('', name: 'app_backlog_index', methods: ['GET'])]
    public function index(BacklogRepository $backlogRepo): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('backlog/index.html.twig', [
            'backlogs' => $backlogRepo->findBy(['owner' => $user], ['addedAt' => 'DESC']),
        ]);
    }

    #[Route('/ajouter/{id}', name: 'app_backlog_add', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function add(
        Game $game,
        Request $request,
        BacklogRepository $backlogRepo,
        EntityManagerInterface $em
    ): Response {
        /** @var User $user */
        $user = $this->getUser();

        $backlog = $backlogRepo->findOneBy(['owner' => $user, 'game' => $game]) ?? new Backlog();
        $isNew = $backlog->getId() === null;

        $form = $this->createForm(BacklogType::class, $backlog);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($isNew) {
                $backlog->setOwner($user);
                $backlog->setGame($game);
                $backlog->setAddedAt(new \DateTimeImmutable());
                $em->persist($backlog);
            }

            $em->flush();
            $this->addFlash('success', $isNew ? 'Jeu ajouté à votre backlog !' : 'Votre backlog a été mis à jour.');
        }

        return $this->redirectToRoute('app_game_show', ['id' => $game->getId()], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/toggle', name: 'app_backlog_toggle', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function toggle(
        Backlog $backlog,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        // Contrôle propriétaire anti-IDOR
        if ($backlog->getOwner() !== $this->getUser()) {
            return $this->json(['error' => 'Accès refusé'], Response::HTTP_FORBIDDEN);
        }

        $data = $request->toArray();
        if (!$this->isCsrfTokenValid('toggle' . $backlog->getId(), $data['_token'] ?? '')) {
            return $this->json(['error' => 'Token CSRF invalide'], Response::HTTP_FORBIDDEN);
        }

        $newStatus = $backlog->getStatus() === 'a_jouer' ? 'termine' : 'a_jouer';
        $backlog->setStatus($newStatus);
        $em->flush();

        return $this->json([
            'status' => $newStatus,
            'label' => $newStatus === 'termine' ? 'Terminé' : 'À jouer',
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_backlog_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(
        Backlog $backlog,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        // Contrôle propriétaire anti-IDOR
        if ($backlog->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer cet élément.');
        }

        $token = $request->getPayload()->getString('_token');
        if ($this->isCsrfTokenValid('delete_backlog' . $backlog->getId(), $token)) {
            $em->remove($backlog);
            $em->flush();
            $this->addFlash('warning', 'Jeu retiré de votre backlog.');
        }

        return $this->redirectToRoute('app_backlog_index', [], Response::HTTP_SEE_OTHER);
    }
}
