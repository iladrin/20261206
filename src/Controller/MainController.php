<?php

namespace App\Controller;

use App\Contact\ContactData;
use App\Contact\ContactHandler;
use App\Form\ContactType;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Service\Attribute\Required;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('main/home.html.twig');
    }


    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function contact(Request $request, ContactHandler $contactHandler, ValidatorInterface $validator): Response
    {
//        if ($request->isMethod('POST')) {
//            $data = $request->request->all();
//
//            $contactData = new ContactData();
//            $contactData->name = $data['name'] ?? null;
//            $contactData->email = $data['email'] ?? null;
//            $contactData->subject = $data['subject'] ?? null;
//            $contactData->message = $data['message'] ?? null;
//
//            $violations = $validator->validate($contactData);
//
//            if (count($violations) === 0) {
//
//                dump($contactHandler)->handle($contactData);
//
//            }
//        }

        $form = $this->createForm(ContactType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $contactHandler->handle($form->getData());
        }

        return $this->render('main/contact.html.twig', [
            'contact_form' => $form->createView(),
        ]);
    }
}
