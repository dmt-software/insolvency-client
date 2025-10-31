<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'adres', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class Adres extends InspubAdresInsolvente implements AdresType
{
    #[JMS\SerializedName('adresType')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $adresType = null;
}
