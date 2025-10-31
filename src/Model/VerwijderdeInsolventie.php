<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'verwijderdeInsolventie', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class VerwijderdeInsolventie
{
    #[JMS\SerializedName('insolventienummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $insolventienummer = null;

    #[JMS\SerializedName('publicatieKenmerk')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $publicatieKenmerk = null;

    #[JMS\SerializedName('reden')]
    #[JMS\Type("string'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $reden = null;
}
