<?php

namespace DMT\Insolvency\Soap\Request;

use DateTime;
use DMT\Insolvency\Soap\Request;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchNaturalPerson', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchNaturalPerson implements Request
{
    #[JMS\SerializedName('dateOfBirth')]
    #[JMS\Type("DateTime<'Y-m-d'>")]
    #[JMS\XmlElement(cdata: false)]
    public null|DateTime $dateOfBirth = null;

    #[JMS\SerializedName('prefix')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    public null|string $prefix = null;

    #[JMS\SerializedName('surname')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    public null|string $surname = null;

    #[JMS\SerializedName('houseNumber')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    #[Assert\PositiveOrZero]
    public null|int $houseNumber = null;

    #[JMS\SerializedName('postalCode')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    #[Assert\Regex('~[1-9][0-9]{3}[A-Z]{2}~')]
    public null|string $postalCode = null;
}
