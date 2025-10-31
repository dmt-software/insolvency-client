<?php

namespace DMT\Insolvency\Model;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'inspubWebserviceInsolvente', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class InspubWebserviceInsolvente
{
    #[JMS\SerializedName('insolvente')]
    #[JMS\Type('DMT\Insolvency\Model\Insolvente')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|Insolvente $insolvente = null;
}
