<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubPersoonWebsite', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubPersoonWebsite implements PersoonType
{
    #[JMS\SerializedName('rechtspersoonlijkheid')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $rechtspersoonlijkheid = null;

    #[JMS\SerializedName('voornaam')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $voornaam = null;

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

    #[JMS\SerializedName('geboortedatum')]
    #[JMS\Type("DateTime<'Y-m-d'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|\DateT $geboortedatum = null;

    #[JMS\SerializedName('geboorteplaats')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $geboorteplaats = null;

    #[JMS\SerializedName('geboorteland')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $geboorteland = null;

    #[JMS\SerializedName('overlijdensdatum')]
    #[JMS\Type("DateTime<'Y-m-d'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|\DateT $overlijdensdatum = null;

    #[JMS\SerializedName('KvKNummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $kvKNummer = null;

    #[JMS\SerializedName('KvKPlaats')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $kvKPlaats = null;
}
