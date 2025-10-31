<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'handelendOnderDeNaam', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class HandelendOnderDeNaam extends InspubHandelendOnderDeNaamElem
{
    #[JMS\SerializedName('voorheen')]
    #[JMS\Type('bool')]
    #[JMS\XmlAttribute]
    public null|bool $voorheen = null;
}
