<?php

namespace DMT\Insolvency\Model;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'verwijderdePublicatieLijst', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class VerwijderdePublicatieLijst
{
    #[JMS\SerializedName('extractiedatum')]
    #[JMS\Type("DateTime<'Y-m-d\\TH:i:sP'>")]
    #[JMS\XmlAttribute]
    public null|DateTime $extractiedatum = null;

    #[JMS\Type('array<DMT\Insolvency\Model\VerwijderdeInsolventie>')]
    #[JMS\XmlList(
        entry: 'verwijderdeInsolventie',
        inline: true,
        namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01'
    )]
    /** @var array<VerwijderdeInsolventie> $verwijderdeInsolventie */
    public null|array $verwijderdeInsolventie = null;
}
