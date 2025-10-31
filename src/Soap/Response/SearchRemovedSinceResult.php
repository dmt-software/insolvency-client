<?php

namespace DMT\Insolvency\Soap\Response;

use DMT\Insolvency\Model\VerwijderdePublicatieLijst;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchRemovedSinceResult', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchRemovedSinceResult
{
    #[JMS\SerializedName('verwijderdePublicatieLijst')]
    #[JMS\Type('DMT\Insolvency\Model\VerwijderdePublicatieLijst')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|VerwijderdePublicatieLijst $verwijderdePublicatieLijst = null;
}
