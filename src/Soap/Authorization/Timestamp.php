<?php

namespace DMT\Insolvency\Soap\Authorization;

use DateTime;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlRoot(
    'Security',
    namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd'
)]
class Timestamp
{
    #[JMS\SerializedName('Id')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute(namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd')]
    public null|string $id = null;

    #[JMS\SerializedName('Created')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd')]
    #[JMS\AccessType(type: 'DateTime<DateTime::RFC3339>')]
    public null|DateTime $created = null;

    #[JMS\SerializedName('Expires')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd')]
    #[JMS\AccessType(type: 'DateTime<DateTime::RFC3339>')]
    public null|DateTime $expires = null;
}
