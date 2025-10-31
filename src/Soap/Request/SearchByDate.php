<?php

namespace DMT\Insolvency\Soap\Request;

use DateTime;
use DMT\Insolvency\Soap\Request;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchByDate', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchByDate implements Request
{
    #[JMS\SerializedName('date')]
    #[JMS\Type("DateTime<'Y-m-d\\TH:i:sP'>")]
    #[JMS\XmlElement(cdata: false)]
    #[Assert\NotNull]
    public null|DateTime $date = null;

    #[JMS\SerializedName('court')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    #[Assert\NotNull]
    #[Assert\Choice(callback: 'DMT\Insolvency\Validation\Court::getListValues')]
    public null|string $court = null;

    #[JMS\SerializedName('pubType')]
    #[JMS\Type('array<string>')]
    #[JMS\XmlElement(namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    #[Assert\Choice(callback: 'DMT\Insolvency\Validation\PublicationType::getListValues', multiple: true, max: 7)]
    public null|array $pubType = null;
}
