<?php

namespace DMT\Insolvency\Model;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/updateWs')]
#[JMS\XmlRoot(name: 'lastUpdate', namespace: 'http://www.rechtspraak.nl/namespaces/updateWs')]
class LastUpdate
{
    #[JMS\SerializedName('lastUpdateDate')]
    #[JMS\Type("DateTime<'Y-m-dP'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/updateWs')]
    public null|DateTime $lastUpdateDate = null;
}
