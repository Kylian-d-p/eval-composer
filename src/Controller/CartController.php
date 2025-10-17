<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    #[Route('/add-to-cart', "addToCart")]
    public function addToCart(ProductRepository $productRepository, Request $request)
    {
        $products = $productRepository->findAll();

        if ($request->isMethod("POST")) {
            $email = $request->request->get('email');

            if (strlen($email) < 5) {
                return $this->render('addToCart.html.twig', [
                    'products' => $products,
                    'error' => 'L\'email doit faire au moins 5 caractères'
                ]);
            }
            $productId = $request->request->get('product-id');
            $product = $productRepository->find($productId);

            if (!$product) {
                return $this->render('addToCart.html.twig', [
                    'products' => $products,
                    'error' => 'Le produit n\'existe pas'
                ]);
            }

            return $this->render('addToCart.html.twig', [
                'products' => $products,
                'success' => 'Le produit ' . $product->getTitle() . ' a bien été ajouté au panier'
            ]);
        }

        return $this->render('addToCart.html.twig', [
            'products' => $products
        ]);
    }
}
