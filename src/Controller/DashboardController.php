<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\StockRepository;
use App\Repository\SaleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard')]
    public function index(
        ProductRepository $productRepository,
        StockRepository $stockRepository,
        SaleRepository $saleRepository
    ): Response {
        // Total counts
        $productsCount = $productRepository->count([]);
        $stocksCount = $stockRepository->count([]);
        $salesCount = $saleRepository->count([]);

        // Fetch latest 5 sales and stocks
        $recentSales = $saleRepository->findBy([], ['id' => 'DESC'], 5);
        $recentStocks = $stockRepository->findBy([], ['id' => 'DESC'], 5);

        // Render dashboard with all required variables
        return $this->render('dashboard/index.html.twig', [
            'productsCount' => $productsCount,
            'stocksCount' => $stocksCount,
            'salesCount' => $salesCount,
            'recentSales' => $recentSales,
            'recentStocks' => $recentStocks,
        ]);
    }
}
