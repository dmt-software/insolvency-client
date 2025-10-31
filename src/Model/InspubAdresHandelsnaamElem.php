<?php

namespace DMT\Insolvency\Model;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubAdresHandelsnaamElem', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubAdresHandelsnaamElem implements AdresType
{
    #[JMS\SerializedName('adresType')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $adresType = null;

    #[JMS\SerializedName('datumBegin')]
    #[JMS\Type("DateTime<'Y-m-dP'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|DateTime $datumBegin = null;

    #[JMS\SerializedName('straat')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $straat = null;

    #[JMS\SerializedName('huisnummer')]
    #[JMS\Type('int')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|int $huisnummer = null;

    #[JMS\SerializedName('huisnummerToevoeging1')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $huisnummerToevoeging1 = null;

    #[JMS\SerializedName('huisnummerToevoeging2')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $huisnummerToevoeging2 = null;

    #[JMS\SerializedName('postcode')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $postcode = null;

    #[JMS\SerializedName('plaats')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $plaats = null;
}
