<?php declare(strict_types=1);

namespace SwagDomainPriority\Subscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntitySearchedEvent;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Sorting\FieldSorting;
use Shopware\Core\System\SalesChannel\SalesChannelDefinition;

class SalesChannelLoadCriteriaSubscriber implements EventSubscriberInterface
{
    /**
     * {@inheritDoc}
     */
    public static function getSubscribedEvents(): array
    {
        return [
            EntitySearchedEvent::class => 'prioritizeSalesChannelDomains',
        ];
    }

    public function prioritizeSalesChannelDomains(EntitySearchedEvent $event): void
    {
        $definition = $event->getDefinition();
        if (!$definition instanceof SalesChannelDefinition) {
            return;
        }

        $criteria = $event->getCriteria();
        
        if (!$criteria->getTitle() || $criteria->getTitle() !== 'base-context-factory::sales-channel') {
            return;
        }

        if (!$criteria->hasAssociation('domains')) {
            return;
        }

        $criteria->getAssociation('domains')
            ->addSorting(
                new FieldSorting('customFields.priority', FieldSorting::ASCENDING, true)
            );
    }
}
