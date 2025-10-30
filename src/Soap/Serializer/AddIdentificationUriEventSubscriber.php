<?php

namespace DMT\Insolvency\Soap\Serializer;

use DMT\Insolvency\Config;
use DMT\Insolvency\Model\Verslag;
use JMS\Serializer\EventDispatcher\EventSubscriberInterface;
use JMS\Serializer\EventDispatcher\ObjectEvent;

final readonly class AddIdentificationUriEventSubscriber implements EventSubscriberInterface
{
    public function __construct(private string $documentUri)
    {
    }

    public static function getSubscribedEvents(): iterable
    {
        return [
            [
                'event' => 'serializer.post_deserialize',
                'method' => 'addGetReportUri',
                'format' => 'soap',
                'class' => Verslag::class,
            ]
        ];
    }

    public function addGetReportUri(ObjectEvent $event): void
    {
        /** @var Verslag $report */
        $report = $event->getObject();

        if ($report->kenmerk) {
            $report->uri = $this->documentUri . $report->kenmerk;
        }
    }
}
