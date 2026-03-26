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
        $productsCount = $productRepository->count([]);
        $stocksCount   = $stockRepository->count([]);
        $salesCount    = $saleRepository->count([]);

        // Total revenue
        $allSales = $saleRepository->findAll();
        $totalRevenue = array_sum(array_map(fn($s) => (float)$s->getTotalAmount(), $allSales));

        $recentSales   = $saleRepository->findBy([], ['id' => 'DESC'], 5);
        $recentStocks  = $stockRepository->findBy([], ['id' => 'DESC'], 5);
        $lowStocks     = array_filter(
            $stockRepository->findAll(),
            fn($s) => $s->getQuantity() <= $s->getReorderLevel()
        );

        return $this->render('dashboard/index.html.twig', [
            'productsCount' => $productsCount,
            'stocksCount'   => $stocksCount,
            'salesCount'    => $salesCount,
            'totalRevenue'  => $totalRevenue,
            'recentSales'   => $recentSales,
            'recentStocks'  => $recentStocks,
            'lowStocksCount'=> count($lowStocks),
        ]);
    }
}
