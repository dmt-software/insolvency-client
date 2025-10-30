<?php

namespace DMT\Insolvency;

/**
 * Class Config
 */
class Config
{
    public function __construct(
        public string $user,
        public string $password,
        public null|string $wsdl = null,
        public string $endPoint = 'https://webservice.rechtspraak.nl/cir.asmx',
        public string $documentUri = 'https://insolventies.rechtspraak.nl/services/verslagenservice/getpdf/',
    ) {
    }
}
