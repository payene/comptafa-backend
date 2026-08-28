<?php
namespace App\EventListener;

use App\Entity\Piece;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use ApiPlatform\Symfony\EventListener\EventPriorities;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

#[AsEventListener(event: 'kernel.view', priority: EventPriorities::PRE_WRITE)]
class SoftDeleteListener
{
    public function __construct(private EntityManagerInterface $em) {}

    public function __invoke(ViewEvent $event): void
    {
        $entity = $event->getControllerResult();
        $method = $event->getRequest()->getMethod();

        if ($entity instanceof Piece && $method === 'DELETE') {
            $entity->setDeletedAt(new \DateTimeImmutable());
            $this->em->flush();

            // Retourner une réponse personnalisée (optionnel)
            $event->setControllerResult(['message' => 'Piece soft deleted']);
            $event->setResponse(
                new Response(
                    json_encode(['message' => 'Piece soft deleted']),
                    Response::HTTP_OK,
                    ['Content-Type' => 'application/json']
                )
            );
        }
    }
}