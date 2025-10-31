<?php

namespace DMT\Insolvency\Soap\Request;

use DateTime;
use DMT\Insolvency\Soap\Request;
use JMS\Serializer\Annotation as JMS;
use Symfony\Component\Validator\Constraints as Assert;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'searchRemovedSince', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class SearchRemovedSince implements Request
{
    #[JMS\SerializedName('modifyDate')]
    #[JMS\Type("DateTime<'Y-m-d\\TH:i:sP'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
    #[Assert\NotNull]
    public null|DateTime $modifyDate = null;
}
