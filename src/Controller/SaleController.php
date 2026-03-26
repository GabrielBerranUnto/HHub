<?php

namespace App\Controller;

use App\Entity\Sale;
use App\Form\SaleType;
use App\Repository\SaleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/sale')]
class SaleController extends AbstractController
{
    #[Route('/', name: 'sale_index')]
    public function index(SaleRepository $saleRepository): Response
    {
        $sales = $saleRepository->findAll();

        return $this->render('sale/index.html.twig', [
            'sales' => $sales,
        ]);
    }

    #[Route('/new', name: 'sale_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $sale = new Sale();
        $form = $this->createForm(SaleType::class, $sale);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Automatically set sale date if not already set
            if (!$sale->getSaleDate()) {
                $sale->setSaleDate(new \DateTime());
            }

            $em->persist($sale);
            $em->flush();

            $this->addFlash('success', 'Sale successfully added!');
            return $this->redirectToRoute('sale_index');
        }

        return $this->render('sale/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/edit/{id}', name: 'sale_edit')]
    public function edit(Sale $sale, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(SaleType::class, $sale);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Sale updated successfully!');
            return $this->redirectToRoute('sale_index');
        }

        return $this->render('sale/edit.html.twig', [
            'form' => $form,
            'sale' => $sale,
        ]);
    }

    #[Route('/delete/{id}', name: 'sale_delete')]
    public function delete(Sale $sale, EntityManagerInterface $em): Response
    {
        $em->remove($sale);
        $em->flush();

        $this->addFlash('success', 'Sale deleted successfully!');
        return $this->redirectToRoute('sale_index');
    }
}
