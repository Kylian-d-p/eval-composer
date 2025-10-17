<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact')]
    public function renderContactPage(Request $request)
    {
        if ($request->isMethod("POST")) {
            return $this->render("contact.html.twig", [
                'success' => 'Notre équipe a bien reçu le message, elle reviendra vers vous'
            ]);
        }
        return $this->render('contact.html.twig');
    }
}
