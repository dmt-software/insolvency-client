<?php

namespace DMT\Insolvency\Soap\Response;

use DMT\Insolvency\Soap\Response;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'getCaseWithReportsResponse', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class GetCaseWithReportsResponse implements Response
{
    #[JMS\SerializedName('getCaseWithReportsResult')]
    #[JMS\Type('DMT\Insolvency\Soap\Response\GetCaseWithReportsResult')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    public GetCaseWithReportsResult $result;
}
