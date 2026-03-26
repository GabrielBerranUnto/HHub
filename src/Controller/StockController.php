<?php

namespace App\Controller;

use App\Entity\Stock;
use App\Form\StockType;
use App\Repository\StockRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/stock')]
class StockController extends AbstractController
{
    #[Route('/', name: 'stock_index')]
    public function index(StockRepository $stockRepository): Response
    {
        $stocks = $stockRepository->findBy([], ['dateAdded' => 'DESC']);

        // Build inventory summary: one row per product (latest stock entry)
        $inventory = [];
        foreach ($stocks as $stock) {
            $pid = $stock->getProduct()->getId();
            if (!isset($inventory[$pid])) {
                $inventory[$pid] = $stock;
            }
        }

        return $this->render('stock/index.html.twig', [
            'stocks'    => $stocks,
            'inventory' => array_values($inventory),
        ]);
    }

    #[Route('/new', name: 'stock_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $stock = new Stock();
        $form  = $this->createForm(StockType::class, $stock);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $stock->setDateAdded(new \DateTime());
            $em->persist($stock);

            // Sync product quantity to this stock entry
            $stock->getProduct()->setQuantity($stock->getQuantity());
            $em->flush();

            $this->addFlash('success', 'Stock added and inventory updated.');
            return $this->redirectToRoute('stock_index');
        }

        return $this->render('stock/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}/edit', name: 'stock_edit')]
    public function edit(Stock $stock, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(StockType::class, $stock);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sync product quantity
            $stock->getProduct()->setQuantity($stock->getQuantity());
            $em->flush();

            $this->addFlash('success', 'Stock updated and inventory synced.');
            return $this->redirectToRoute('stock_index');
        }

        return $this->render('stock/edit.html.twig', ['form' => $form, 'stock' => $stock]);
    }

    #[Route('/{id}/delete', name: 'stock_delete', methods: ['POST'])]
    public function delete(Stock $stock, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $stock->getId(), $request->request->get('_token'))) {
            // Reset product quantity to 0 when stock is removed
            $stock->getProduct()->setQuantity(0);
            $em->remove($stock);
            $em->flush();
            $this->addFlash('success', 'Stock entry deleted.');
        }

        return $this->redirectToRoute('stock_index');
    }
}
