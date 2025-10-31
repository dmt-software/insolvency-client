<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubCbvers', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubCbvers
{
    /** @var array<InspubCbvElem> $cbv */
    #[JMS\Type('array<DMT\Insolvency\Model\InspubCbvElem>')]
    #[JMS\XmlList(entry: 'cbv', inline: true, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|array $cbv = null;
}
