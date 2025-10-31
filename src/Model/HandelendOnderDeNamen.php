<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'handelendOnderDeNamen', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class HandelendOnderDeNamen
{
    #[JMS\Type('array<DMT\Insolvency\Model\HandelendOnderDeNaam>')]
    #[JMS\XmlList(
        entry: 'handelendOnderDeNaam',
        inline: true,
        namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01'
    )]
    /** @var array<HandelendOnderDeNaam> $handelendOnderDeNaam */
    public null|array $handelendOnderDeNaam = null;
}
