<?php

namespace DMT\Insolvency\Soap\Response;

use DMT\Insolvency\Model\PublicatieLijst;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchModifiedSinceResult', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchModifiedSinceResult
{
    #[JMS\SerializedName('publicatieLijst')]
    #[JMS\Type('DMT\Insolvency\Model\PublicatieLijst')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|PublicatieLijst $publicatieLijst = null;
}
