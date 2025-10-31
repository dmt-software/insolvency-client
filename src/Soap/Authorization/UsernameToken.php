<?php

namespace DMT\Insolvency\Soap\Authorization;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlRoot(
    'UsernameToken',
    namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd'
)]
class UsernameToken
{
    #[JMS\SerializedName('Id')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute(namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd')]
    public null|string $id = null;

    #[JMS\SerializedName('Username')]
    #[JMS\Type(Username::class)]
    #[JMS\XmlElement(
        cdata: false,
        namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd'
    )]
    public null|Username $username = null;

    #[JMS\SerializedName('Password')]
    #[JMS\Type(Password::class)]
    #[JMS\XmlElement(
        cdata: false,
        namespace: 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd'
    )]
    public null|Password $password = null;
}
