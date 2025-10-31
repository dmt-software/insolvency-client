<?php

namespace DMT\Insolvency\Soap\Request;

use DMT\Insolvency\Soap\Request;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'GetLastUpdate', namespace: 'http://www.rechtspraak.nl/namespaces/cir01')]
class GetLastUpdate implements Request
{
    /** No arguments for this request */
}
