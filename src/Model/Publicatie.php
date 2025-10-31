<?php

namespace DMT\Insolvency\Model;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'publicatie', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class Publicatie implements PublicatieCode, RechtbankCode
{
    #[JMS\SerializedName('publicatieDatum')]
    #[JMS\Type("DateTime<'Y-m-d'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|DateTime $publicatieDatum = null;

    #[JMS\SerializedName('publicatieKenmerk')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $publicatieKenmerk = null;

    #[JMS\SerializedName('publicatieOmschrijving')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $publicatieOmschrijving = null;

    #[JMS\SerializedName('publicatieSoortCode')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $publicatieSoortCode = null;

    #[JMS\SerializedName('zittingslocatie')]
    #[JMS\Type('DMT\Insolvency\Model\InspubZittingslocatie')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|InspubZittingslocatie $zittingslocatie = null;

    #[JMS\SerializedName('publicerendeInstantieCode')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $publicerendeInstantieCode = null;
}
