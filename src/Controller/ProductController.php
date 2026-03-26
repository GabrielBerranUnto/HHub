<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Stock;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use App\Repository\StockRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/product')]
class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_index', methods: ['GET'])]
    public function index(ProductRepository $productRepository, StockRepository $stockRepository): Response
    {
        $products = $productRepository->findAll();

        // Map product id => latest stock entry
        $stockMap = [];
        foreach ($stockRepository->findBy([], ['dateAdded' => 'DESC']) as $stock) {
            $pid = $stock->getProduct()->getId();
            if (!isset($stockMap[$pid])) {
                $stockMap[$pid] = $stock;
            }
        }

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'stockMap' => $stockMap,
        ]);
    }

    #[Route('/new', name: 'product_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $product = new Product();
        $form    = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->saveUploadedImage($request, $product, $slugger);
            $em->persist($product);
            $em->flush();
            $this->addFlash('success', 'Product added successfully.');
            return $this->redirectToRoute('product_index');
        }

        return $this->render('product/new.html.twig', ['productForm' => $form->createView()]);
    }

    #[Route('/{id}', name: 'product_show', methods: ['GET'])]
    public function show(Product $product, StockRepository $stockRepository): Response
    {
        $stocks = $stockRepository->findBy(['product' => $product], ['dateAdded' => 'DESC']);

        return $this->render('product/show.html.twig', [
            'product' => $product,
            'stocks'  => $stocks,
        ]);
    }

    #[Route('/{id}/edit', name: 'product_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Product $product, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->saveUploadedImage($request, $product, $slugger);
            $em->flush();
            $this->addFlash('success', 'Product updated successfully.');
            return $this->redirectToRoute('product_index');
        }

        return $this->render('product/edit.html.twig', [
            'form'    => $form->createView(),
            'product' => $product,
        ]);
    }

    #[Route('/{id}/restock', name: 'product_restock', methods: ['POST'])]
    public function restock(Request $request, Product $product, EntityManagerInterface $em): Response
    {
        $qty = (int) $request->request->get('restock_qty', 0);

        if ($qty > 0) {
            $product->setQuantity($product->getQuantity() + $qty);

            // Create a stock entry for the restock
            $stock = new Stock();
            $stock->setProduct($product);
            $stock->setQuantity($product->getQuantity());
            $stock->setReorderLevel(
                $request->request->get('reorder_level') !== null
                    ? (int) $request->request->get('reorder_level')
                    : 10
            );
            $stock->setDateAdded(new \DateTime());
            $em->persist($stock);
            $em->flush();

            $this->addFlash('success', "Restocked +{$qty} units. New quantity: {$product->getQuantity()}.");
        }

        return $this->redirectToRoute('product_show', ['id' => $product->getId()]);
    }

    #[Route('/{id}', name: 'product_delete', methods: ['POST'])]
    public function delete(Request $request, Product $product, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $product->getId(), $request->request->get('_token'))) {
            // Remove image file if exists
            if ($product->getImageName()) {
                $path = $this->getParameter('kernel.project_dir') . '/public/uploads/products/' . $product->getImageName();
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $em->remove($product);
            $em->flush();
            $this->addFlash('success', 'Product deleted.');
        }

        return $this->redirectToRoute('product_index');
    }

    private function saveUploadedImage(Request $request, Product $product, SluggerInterface $slugger): void
    {
        $uploadedFile = $request->files->get('product_image');
        if (!$uploadedFile) return;

        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/products';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        if ($product->getImageName()) {
            $old = $uploadDir . '/' . $product->getImageName();
            if (file_exists($old)) unlink($old);
        }

        $newFilename = $slugger->slug(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . uniqid() . '.' . $uploadedFile->guessExtension();
        $uploadedFile->move($uploadDir, $newFilename);
        $product->setImageName($newFilename);
    }
}
