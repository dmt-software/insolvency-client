<?php

namespace DMT\Insolvency\Soap\Authorization;

use JMS\Serializer\Annotation as JMS;

class Username
{
    public function __construct(
        #[JMS\Type('string')]
        #[JMS\XmlValue(cdata: false)]
        public string $username
    ) {
    }
}
