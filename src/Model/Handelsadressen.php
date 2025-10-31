<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

/**
 * Class Handelsadressen
 */
#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'handelsadressen', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class Handelsadressen
{

    #[JMS\Type('array<DMT\Insolvency\Model\InspubAdresHandelsnaamElem>')]
    #[JMS\XmlList(entry: 'handelsadres', inline: true, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    /** @var array<InspubAdresHandelsnaamElem> $handelsadres */
    public null|array $handelsadres = null;
}
