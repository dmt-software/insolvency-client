<?php

namespace DMT\Insolvency\Soap\Response;

use DMT\Insolvency\Soap\Response;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchReportsSinceResponse', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchReportsSinceResponse implements Response
{
    #[JMS\SerializedName('searchReportsSinceResult')]
    #[JMS\Type('DMT\Insolvency\Soap\Response\SearchReportsSinceResult')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    public SearchReportsSinceResult $result;
}
