<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'beschikbareVerslagen', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class BeschikbareVerslagen
{
    #[JMS\Type('array<DMT\Insolvency\Model\Verslag>')]
    #[JMS\XmlList(entry: 'verslag', inline: true, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    /** @var array<Verslag> $verslag */
    public null|array $verslag = null;
}
