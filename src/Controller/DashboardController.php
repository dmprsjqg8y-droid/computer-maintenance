<?php

namespace App\Controller;

use App\Repository\ComputerRepository;
use App\Repository\MaintenanceRequestRepository;
use App\Repository\TechnicianRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        ComputerRepository $computerRepository,
        MaintenanceRequestRepository $maintenanceRequestRepository,
        TechnicianRepository $technicianRepository
    ): Response
    {
        $totalComputers = count($computerRepository->findAll());
        $pendingRequests = $maintenanceRequestRepository->countByStatus('Pending');
        $inProgressRequests = $maintenanceRequestRepository->countByStatus('In Progress');
        $completedRequests = $maintenanceRequestRepository->countByStatus('Completed');
        $availableTechnicians = count($technicianRepository->findAvailableTechnicians());
        
        $recentRequests = $maintenanceRequestRepository->findBy([], ['createdAt' => 'DESC'], 5);

        // Chart data: Monthly trend (last 6 months)
        $allRequests = $maintenanceRequestRepository->findAll();
        $monthlyData = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = new \DateTime();
            $date->modify("-$i months");
            $monthlyLabels[] = $date->format('M Y');
            
            $startOfMonth = (clone $date)->modify('first day of this month')->setTime(0, 0, 0);
            $endOfMonth = (clone $date)->modify('last day of this month')->setTime(23, 59, 59);
            
            $count = 0;
            foreach ($allRequests as $request) {
                if ($request->getCreatedAt() >= $startOfMonth && $request->getCreatedAt() <= $endOfMonth) {
                    $count++;
                }
            }
            $monthlyData[] = $count;
        }
        $trendData = [
            'labels' => $monthlyLabels,
            'data' => $monthlyData
        ];

        return $this->render('dashboard/index.html.twig', [
            'totalComputers' => $totalComputers,
            'pendingRequests' => $pendingRequests,
            'inProgressRequests' => $inProgressRequests,
            'completedRequests' => $completedRequests,
            'availableTechnicians' => $availableTechnicians,
            'recentRequests' => $recentRequests,
            'trendData' => $trendData,
        ]);
    }
}
