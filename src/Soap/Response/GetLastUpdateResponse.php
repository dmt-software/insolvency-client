<?php

namespace DMT\Insolvency\Soap\Response;

use DMT\Insolvency\Soap\Response;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'GetLastUpdateResponse', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class GetLastUpdateResponse implements Response
{
    #[JMS\SerializedName('GetLastUpdateResult')]
    #[JMS\Type('DMT\Insolvency\Soap\Response\GetLastUpdateResult')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    public GetLastUpdateResult $result;
}
