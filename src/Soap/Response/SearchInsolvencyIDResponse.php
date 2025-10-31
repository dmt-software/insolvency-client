<?php

namespace DMT\Insolvency\Soap\Response;

use DMT\Insolvency\Soap\Response;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchInsolvencyIDResponse', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchInsolvencyIDResponse implements Response
{
    #[JMS\SerializedName('searchInsolvencyIDResult')]
    #[JMS\Type('DMT\Insolvency\Soap\Response\SearchInsolvencyIDResult')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    public SearchInsolvencyIDResult $result;
}
