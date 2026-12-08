<?php

namespace App\Controller;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Service\Attribute\Required;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('main/home.html.twig');
    }


    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function contact(Request $request, MailerInterface $mailer): Response
    {
        if ($request->isMethod('POST')) {
            $data = $request->request->all();

            // Dans un nouveau service :
            // 1. Envoyer l'email de contact
            // 2. Créer un log pour signifier que l'email a été envoyé
            // 3. (optionnel) Envoyer un email de confirmation à l'utilisateur

            $message = new TemplatedEmail()
                ->subject($data['subject'])
                ->from($data['email'])
                ->to('contact@example.com')
                ->text('This is the plain text content of the email.')
                ->htmlTemplate('emails/contact.html.twig')
                ->context([
                    'name' => $data['name'],
                    'subject' => $data['subject'],
                    'message' => $data['message'],
                ]);

            $mailer->send($message);
        }

        return $this->render('main/contact.html.twig');
    }
}
