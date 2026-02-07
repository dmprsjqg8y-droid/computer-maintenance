<?php

namespace App\Controller;

use App\Entity\MaintenanceHistory;
use App\Entity\MaintenanceRequest;
use App\Form\MaintenanceRequestType;
use App\Repository\MaintenanceRequestRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/maintenance')]
class MaintenanceRequestController extends AbstractController
{
    #[Route('/', name: 'app_maintenance_index', methods: ['GET'])]
    public function index(MaintenanceRequestRepository $maintenanceRequestRepository): Response
    {
        return $this->render('maintenance_request/index.html.twig', [
            'maintenance_requests' => $maintenanceRequestRepository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'app_maintenance_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $maintenanceRequest = new MaintenanceRequest();
        $maintenanceRequest->setRequester($this->getUser());
        
        $form = $this->createForm(MaintenanceRequestType::class, $maintenanceRequest);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Add history entry
            $history = new MaintenanceHistory();
            $history->setAction('Created');
            $history->setDescription('Maintenance request created');
            $history->setCreatedBy($this->getUser()->getUserIdentifier());
            $maintenanceRequest->addHistory($history);

            $entityManager->persist($maintenanceRequest);
            $entityManager->flush();

            $this->addFlash('success', 'Maintenance request created successfully!');

            return $this->redirectToRoute('app_maintenance_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('maintenance_request/new.html.twig', [
            'maintenance_request' => $maintenanceRequest,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_maintenance_show', methods: ['GET'])]
    public function show(MaintenanceRequest $maintenanceRequest): Response
    {
        return $this->render('maintenance_request/show.html.twig', [
            'maintenance_request' => $maintenanceRequest,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_maintenance_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MaintenanceRequest $maintenanceRequest, EntityManagerInterface $entityManager): Response
    {
        $oldStatus = $maintenanceRequest->getStatus();
        
        $form = $this->createForm(MaintenanceRequestType::class, $maintenanceRequest);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Add history entry if status changed
            if ($oldStatus !== $maintenanceRequest->getStatus()) {
                $history = new MaintenanceHistory();
                $history->setAction('Status Changed');
                $history->setDescription('Status changed from ' . $oldStatus . ' to ' . $maintenanceRequest->getStatus());
                $history->setCreatedBy($this->getUser()->getUserIdentifier());
                $maintenanceRequest->addHistory($history);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Maintenance request updated successfully!');

            return $this->redirectToRoute('app_maintenance_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('maintenance_request/edit.html.twig', [
            'maintenance_request' => $maintenanceRequest,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_maintenance_delete', methods: ['POST'])]
    public function delete(Request $request, MaintenanceRequest $maintenanceRequest, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$maintenanceRequest->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($maintenanceRequest);
            $entityManager->flush();

            $this->addFlash('success', 'Maintenance request deleted successfully!');
        }

        return $this->redirectToRoute('app_maintenance_index', [], Response::HTTP_SEE_OTHER);
    }
}
