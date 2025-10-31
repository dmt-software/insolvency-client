<?php

namespace DMT\Insolvency\Model;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'publicatieLijst', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class PublicatieLijst
{
    #[JMS\SerializedName('extractiedatum')]
    #[JMS\Type("DateTime<'Y-m-d\\TH:i:sP'>")]
    #[JMS\XmlAttribute]
    public null|DateTime $extractiedatum = null;

    #[JMS\Type('array<DMT\Insolvency\Model\PublicatieReference>')]
    #[JMS\XmlList(
        entry: 'publicatieKenmerk',
        inline: true,
        namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01'
    )]
    /** @var array<PublicatieReference> $publicaties */
    public null|array $publicaties = null;
}
