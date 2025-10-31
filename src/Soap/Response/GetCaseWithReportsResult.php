<?php

namespace DMT\Insolvency\Soap\Response;

use DMT\Insolvency\Model\InspubWebserviceInsolvente;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'getCaseWithReportsResult', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class GetCaseWithReportsResult
{
    #[JMS\SerializedName('inspubWebserviceInsolvente')]
    #[JMS\Type('DMT\Insolvency\Model\InspubWebserviceInsolvente')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null| InspubWebserviceInsolvente $inspubWebserviceInsolvente = null;
}
