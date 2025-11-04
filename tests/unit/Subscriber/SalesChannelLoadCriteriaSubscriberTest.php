<?php declare(strict_types=1);

namespace SwagDomainPriority\Tests\Unit\Subscriber;

use PHPUnit\Framework\TestCase;
use Shopware\Core\Checkout\Document\DocumentDefinition;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntitySearchedEvent;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Sorting\FieldSorting;
use Shopware\Core\System\SalesChannel\SalesChannelDefinition;
use SwagDomainPriority\Subscriber\SalesChannelLoadCriteriaSubscriber;

class SalesChannelLoadCriteriaSubscriberTest extends TestCase
{
    public function testGetSubscriberEvents(): void {
        static::assertSame([
            EntitySearchedEvent::class => 'prioritizeSalesChannelDomains'
        ], SalesChannelLoadCriteriaSubscriber::getSubscribedEvents());
    }

    public function testPrioritizeSalesChannelDomainsWithDifferentDefinition(): void
    {
        $subscriber = new SalesChannelLoadCriteriaSubscriber();

        $criteria = $this->getSampleCriteria();

        $event = new EntitySearchedEvent($criteria, new DocumentDefinition(), Context::createDefaultContext());

        static::assertEmpty($criteria->getAssociation('domains')->getSorting());
        $subscriber->prioritizeSalesChannelDomains($event);
    }

    public function testPrioritizeSalesChannelDomainsWithInvalidCriteriaTitle(): void
    {
        $subscriber = new SalesChannelLoadCriteriaSubscriber();

        $criteria = $this->getSampleCriteria();
        $criteria->setTitle('diff-title');

        $event = new EntitySearchedEvent($criteria, new SalesChannelDefinition(), Context::createDefaultContext());

        static::assertEmpty($criteria->getAssociation('domains')->getSorting());
        $subscriber->prioritizeSalesChannelDomains($event);
    }

    public function testPrioritizeSalesChannelDomainsButNoDomainsAssociationInCriteria(): void
    {
        $subscriber = new SalesChannelLoadCriteriaSubscriber();

        $criteria = $this->getSampleCriteria();
        $criteria->removeAssociation('domains');

        $event = new EntitySearchedEvent($criteria, new SalesChannelDefinition(), Context::createDefaultContext());

        static::assertEmpty($criteria->getAssociation('domains')->getSorting());
        $subscriber->prioritizeSalesChannelDomains($event);
    }

    public function testPrioritySalesChannelDomains(): void
    {
        $subscriber = new SalesChannelLoadCriteriaSubscriber();

        $criteria = $this->getSampleCriteria();

        $event = new EntitySearchedEvent($criteria, new SalesChannelDefinition(), Context::createDefaultContext());

        $subscriber->prioritizeSalesChannelDomains($event);
        $sortings = $criteria->getAssociation('domains')->getSorting();
        static::assertCount(1, $sortings);
        $firstSorting = $sortings[0];
        static::assertInstanceOf(FieldSorting::class, $firstSorting);
        static::assertSame('customFields.priority', $firstSorting->getField());
        static::assertSame(FieldSorting::ASCENDING, $firstSorting->getDirection());
        static::assertTrue($firstSorting->getNaturalSorting());
    }

    private function getSampleCriteria(): Criteria
    {
        $criteria = new Criteria();
        $criteria->setTitle('base-context-factory::sales-channel');
        $criteria->addAssociation('domains');

        return $criteria;
    }
}