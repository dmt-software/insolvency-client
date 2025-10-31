<?php

namespace DMT\Insolvency\Soap\Request;

use DMT\Insolvency\Soap\Request;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchInsolvencyID', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchInsolvencyID implements Request
{
    #[JMS\SerializedName('insolvencyID')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    #[Assert\NotNull]
    #[Assert\Regex('~[F|S|R]\.(\d{2}/){0,1}\d{2}/\d{1,4}~')]
    public null|string $insolvencyID = null;

    #[JMS\SerializedName('court')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    #[Assert\Choice(callback: 'DMT\Insolvency\Validation\Court::getListValues')]
    public null|string $court = null;
}
