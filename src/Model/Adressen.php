<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'adressen', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class Adressen
{
    #[JMS\SerializedName('geheimAdres')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|bool $geheimAdres = null;

    #[JMS\Type('array<DMT\Insolvency\Model\Adres>')]
    #[JMS\XmlList(entry: 'adres', inline: true, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    /** @var array<Adres> $adres */
    public null|array $adres = null;
}
