<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubZittingslocatie', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubZittingslocatie
{
    #[JMS\SerializedName('straat')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $straat = null;

    #[JMS\SerializedName('huisnummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $huisnummer = null;

    #[JMS\SerializedName('huisnummerToevoeging')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $huisnummerToevoeging = null;

    #[JMS\SerializedName('plaats')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $plaats = null;
}
