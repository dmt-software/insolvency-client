<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubHandelendOnderDeNaamElem', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubHandelendOnderDeNaamElem
{
    #[JMS\SerializedName('handelsnaam')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $handelsnaam = null;

    #[JMS\SerializedName('KvKNummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $kvKNummer = null;

    #[JMS\SerializedName('KvKPlaats')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $kvKPlaats = null;

    #[JMS\SerializedName('handelsadressen')]
    #[JMS\Type('DMT\Insolvency\Model\Handelsadressen')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|Handelsadressen $handelsadressen = null;
}
