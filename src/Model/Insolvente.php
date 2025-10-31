<?php

namespace DMT\Insolvency\Model;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'insolvente', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class Insolvente
{
    #[JMS\SerializedName('ssrNummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $ssrNummer = null;

    #[JMS\SerializedName('preHGKInsolventieNummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $preHGKInsolventieNummer = null;

    #[JMS\SerializedName('insolventienummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $insolventienummer = null;

    #[JMS\SerializedName('behandelendeInstantieCode')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $behandelendeInstantieCode = null;

    #[JMS\SerializedName('behandelendeInstantieNaam')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $behandelendeInstantieNaam = null;

    #[JMS\SerializedName('behandelendeVestigingCode')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $behandelendeVestigingCode = null;

    #[JMS\SerializedName('behandelendeVestigingNaam')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $behandelendeVestigingNaam = null;

    #[JMS\SerializedName('isPreHGKGepubliceerd')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|bool $isPreHGKGepubliceerd = null;

    #[JMS\SerializedName('persoon')]
    #[JMS\Type('DMT\Insolvency\Model\InspubPersoonWebsite')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|InspubPersoonWebsite $persoon = null;

    #[JMS\SerializedName('RC')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $rC = null;

    #[JMS\SerializedName('VorigeRC')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $vorigeRC = null;

    #[JMS\SerializedName('vorigInsolventienummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $vorigInsolventienummer = null;

    #[JMS\SerializedName('adressen')]
    #[JMS\Type('DMT\Insolvency\Model\Adressen')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|Adressen $adressen = null;

    #[JMS\SerializedName('handelendOnderDeNamen')]
    #[JMS\Type('DMT\Insolvency\Model\HandelendOnderDeNamen')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|HandelendOnderDeNamen $handelendOnderDeNamen = null;

    #[JMS\SerializedName('cbvers')]
    #[JMS\Type('DMT\Insolvency\Model\InspubCbvers')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|InspubCbvers $cbvers = null;

    #[JMS\SerializedName('publicatiegeschiedenis')]
    #[JMS\Type('DMT\Insolvency\Model\InspubPublicatiegeschiedenis')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|InspubPublicatiegeschiedenis $publicatiegeschiedenis = null;

    #[JMS\SerializedName('beschikbareVerslagen')]
    #[JMS\Type('DMT\Insolvency\Model\BeschikbareVerslagen')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|BeschikbareVerslagen $beschikbareVerslagen = null;

    #[JMS\SerializedName('eindeVindbaarheid')]
    #[JMS\Type("DateTime<'Y-m-d'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|DateTime $eindeVindbaarheid = null;
}
