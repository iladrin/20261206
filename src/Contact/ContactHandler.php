<?php

namespace App\Contact;

use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Mailer\MailerInterface;

readonly class ContactHandler
{
    public function __construct(
        private MailerInterface $mailer,
        #[Target('demo')] private LoggerInterface $logger,
        #[Autowire(param: 'app.email.contact')] private string $contactEmail
    ) {}

    public function handle(array $data): void
    {
        $message = new TemplatedEmail()
            ->subject($data['subject'])
            ->from($data['email'])
            ->to($this->contactEmail)
            ->text('This is the plain text content of the email.')
            ->htmlTemplate('emails/contact.html.twig')
            ->context([
                'name' => $data['name'],
                'subject' => $data['subject'],
                'message' => $data['message'],
            ]);

        $this->mailer->send($message);
        $this->logger->info('Contact form submitted', $data);
    }
}
