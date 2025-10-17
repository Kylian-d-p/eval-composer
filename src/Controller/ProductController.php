<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{

    #[Route('/products', name: 'products')]
    public function renderProductsPage(ProductRepository $productRepository)
    {
        $products = $productRepository->findAll();
        return $this->render('listProducts.html.twig', [
            'products' => $products
        ]);
    }

    #[Route('/create-product', name: 'createProduct')]
    public function renderCreateProductPage(Request $request, EntityManagerInterface $entityManager)
    {
        if ($request->isMethod("POST")) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $price = $request->request->get('price');
            $promoPrice = $request->request->get('promo-price');
            $image = $request->request->get('image');

            // title and description length must be at least 5 characters
            if (strlen($title) < 5 || strlen($description) < 5) {
                return $this->render('createProduct.html.twig', [
                    'error' => 'Le titre et la description doivent faire au moins 5 caractères'
                ]);
            }

            // price must be parsed to float and greater than 0
            $price = floatval($price);
            if ($price <= 0) {
                return $this->render('createProduct.html.twig', [
                    'error' => 'Le prix doit être un nombre supérieur à 0'
                ]);
            }

            // promo price is null if empty string or parsed to float and less than price
            $promoPrice = $promoPrice === "" ? null : floatval($promoPrice);
            if ($promoPrice !== null && ($promoPrice >= $price || $promoPrice <= 0)) {
                return $this->render('createProduct.html.twig', [
                    'error' => 'Le prix promotionnel doit être un nombre inférieur au prix, et supérieur à 0'
                ]);
            }

            $product = new Product();
            $product->setTitle($title);
            $product->setDescription($description);
            $product->setPrice($price);
            $product->setPromoPrice($promoPrice);
            $product->setImage($image);

            $entityManager->persist($product);
            $entityManager->flush();

            return $this->redirectToRoute("products");
        }
        return $this->render('createProduct.html.twig');
    }

    #[Route('/product/{id}', name: 'product')]
    public function renderProductPage($id, ProductRepository $productRepository)
    {
        $product = $productRepository->find($id);
        if (!$product) {
            return $this->redirectToRoute("products");
        }

        return $this->render('product.html.twig', [
            'product' => $product
        ]);
    }

    #[Route('/delete-product/{id}', name: 'deleteProduct')]
    public function deleteProduct($id, ProductRepository $productRepository, EntityManagerInterface $entityManager)
    {
        $product = $productRepository->find($id);
        if ($product) {
            $entityManager->remove($product);
            $entityManager->flush();
        }
        return $this->redirectToRoute("products");
    }

    #[Route('/edit-product/{id}', name: 'editProduct')]
    public function renderEditProductPage($id, Request $request, ProductRepository $productRepository, EntityManagerInterface $entityManager)
    {
        $product = $productRepository->find($id);
        if (!$product) {
            return $this->redirectToRoute("products");
        }

        if ($request->isMethod("POST")) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $price = $request->request->get('price');
            $promoPrice = $request->request->get('promo-price');
            $image = $request->request->get('image');

            // title and description length must be at least 5 characters
            if (strlen($title) < 5 || strlen($description) < 5) {
                return $this->render('editProduct.html.twig', [
                    'product' => $product,
                    'error' => 'Le titre et la description doivent faire au moins 5 caractères'
                ]);
            }

            // price must be parsed to float and greater than 0
            $price = floatval($price);
            if ($price <= 0) {
                return $this->render('editProduct.html.twig', [
                    'product' => $product,
                    'error' => 'Le prix doit être un nombre supérieur à 0'
                ]);
            }

            // promo price is null if empty string or parsed to float and less than price
            $promoPrice = $promoPrice === "" ? null : floatval($promoPrice);
            if ($promoPrice !== null && ($promoPrice >= $price || $promoPrice <= 0)) {
                return $this->render('editProduct.html.twig', [
                    'product' => $product,
                    'error' => 'Le prix promotionnel doit être un nombre inférieur au prix, et supérieur à 0'
                ]);
            }

            $product->setTitle($title);
            $product->setDescription($description);
            $product->setPrice($price);
            $product->setPromoPrice($promoPrice);
            $product->setImage($image);

            $entityManager->persist($product);
            $entityManager->flush();

            return $this->redirectToRoute("products");
        }
        return $this->render('editProduct.html.twig', [
            'product' => $product
        ]);

    }
}
