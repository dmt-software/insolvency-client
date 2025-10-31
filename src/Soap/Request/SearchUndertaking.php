<?php

namespace DMT\Insolvency\Soap\Request;

use DMT\Insolvency\Soap\Request;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchUndertaking', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchUndertaking implements Request
{
    #[JMS\SerializedName('name')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    public null|string $name = null;

    #[JMS\SerializedName('commercialRegisterID')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    #[Assert\Regex('~^\d{5,8}$~')]
    public null|string $commercialRegisterID = null;

    #[JMS\SerializedName('postalCode')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    #[Assert\Regex('~[1-9][0-9]{3}[A-Z]{2}~')]
    public null|string $postalCode = null;

    #[JMS\SerializedName('houseNumber')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    #[Assert\PositiveOrZero]
    public null|int $houseNumber = null;
}
