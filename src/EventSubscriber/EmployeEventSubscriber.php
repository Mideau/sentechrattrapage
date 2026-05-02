<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

class EmployeEventSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly LoggerInterface $logger,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST   => 'onKernelRequest',
            KernelEvents::EXCEPTION => ['onKernelException', 0],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $routeName = (string) $event->getRequest()->attributes->get('_route', '');

        if (str_starts_with($routeName, 'app_employe')) {
            $this->logger->info('Route employé accédée', [
                'route'  => $routeName,
                'method' => $event->getRequest()->getMethod(),
                'path'   => $event->getRequest()->getPathInfo(),
                'ip'     => $event->getRequest()->getClientIp(),
            ]);
        }
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $exception = $event->getThrowable();

        $this->logger->error('Exception non capturée', [
            'message' => $exception->getMessage(),
            'class'   => $exception::class,
            'file'    => $exception->getFile(),
            'line'    => $exception->getLine(),
        ]);

        // pas de redirect ici, sinon boucle infini si cette page plante aussi
        if ($exception instanceof HttpExceptionInterface) {
            return;
        }
    }
}
