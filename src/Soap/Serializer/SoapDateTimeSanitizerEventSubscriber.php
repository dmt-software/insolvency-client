<?php

namespace DMT\Insolvency\Soap\Serializer;

use Exception;
use JMS\Serializer\EventDispatcher\EventSubscriberInterface;
use JMS\Serializer\EventDispatcher\PreDeserializeEvent;
use JMS\Serializer\Exception\RuntimeException;

final class SoapDateTimeSanitizerEventSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): iterable
    {
        return [
            [
                'event' => 'serializer.pre_deserialize',
                'method' => 'sanitizeDateTime',
                'format' => 'soap',
            ]
        ];
    }

    /**
     * Fix the datetime format, before it is deserialized.
     *
     * @throws RuntimeException
     */
    public function sanitizeDateTime(PreDeserializeEvent $event): void
    {
        if ($event->getType()['name'] !== 'DateTime' || empty($event->getData())) {
            return;
        }

        try {
            $dateTime = new \DateTime($event->getData()[0]);

            $element = simplexml_load_string(
                sprintf('<x attr="%s"/>', $dateTime->format($event->getType()['params'][0]))
            );

            $event->setData($element->attributes()['attr']);
        } catch (Exception $exception) {
            throw new RuntimeException(sprintf('"%s" is not a datetime', $event->getData()[0]));
        }
    }
}
