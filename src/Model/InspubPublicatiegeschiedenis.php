<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubPublicatiegeschiedenis', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubPublicatiegeschiedenis
{
    /** @var array<Publicatie> $publicatie */
    #[JMS\Type('array<DMT\Insolvency\Model\Publicatie>')]
    #[JMS\XmlList(entry: 'publicatie', inline: true, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public array $publicatie;

    #[JMS\SerializedName('instroomLegacy')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|bool $instroomLegacy = null;
}
