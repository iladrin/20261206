<?php

namespace App\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;
use Symfony\Contracts\Service\Attribute\Required;

final class SecurityLoginListener
{
    #[Required]
    #[Target('debug')]
    public LoggerInterface $logger;

    #[AsEventListener(event: 'security.interactive_login')]
    public function onSecurityInteractiveLogin(InteractiveLoginEvent $event): void
    {
        $this->logger->debug($event->getAuthenticationToken()->getUser()->getUserIdentifier() . ' vient de se connecter');
    }
}
