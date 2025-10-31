<?php

namespace DMT\Insolvency\Model;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubCbvElem', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubCbvElem implements BeheerderType
{
    #[JMS\SerializedName('datumBegin')]
    #[JMS\Type("DateTime<'Y-m-d'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|DateTime $datumBegin = null;

    #[JMS\SerializedName('datumEind')]
    #[JMS\Type("DateTime<'Y-m-d'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|DateTime $datumEind = null;

    #[JMS\SerializedName('titulatuur')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $titulatuur = null;

    #[JMS\SerializedName('voorletters')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $voorletters = null;

    #[JMS\SerializedName('voorvoegsel')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $voorvoegsel = null;

    #[JMS\SerializedName('achternaam')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $achternaam = null;

    #[JMS\SerializedName('CB')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $cB = null;

    #[JMS\SerializedName('adres')]
    #[JMS\Type('DMT\Insolvency\Model\InspubAdresCBElem')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|InspubAdresCBElem $adres = null;
}
