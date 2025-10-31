<?php

namespace DMT\Insolvency\Soap\Authorization;

use JMS\Serializer\Annotation as JMS;

class Password
{
    public function __construct(
        #[JMS\Type('string')]
        #[JMS\XmlValue(cdata: false)]
        public string $password,

        #[JMS\SerializedName('Type')]
        #[JMS\Type('string')]
        #[JMS\XmlAttribute]
        public null|string $typeUri = null
    ) {
    }
}
