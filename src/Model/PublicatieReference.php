<?php

namespace DMT\Insolvency\Model;

use Closure;
use DMT\Insolvency\Client;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace('http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot('publicatieKenmerk', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
class PublicatieReference implements ConstructWithClientInterface
{
    use LazyLoadingPropertyTrait;

    #[JMS\Type('string')]
    #[JMS\XmlValue]
    public null|string $publicatieKenmerk = null;

    #[JMS\ReadOnlyProperty]
    private null|Closure|Insolvente $insolvente;

    public function __construct(Client $client)
    {
        $this->insolvente = fn() => $this->publicatieKenmerk
            ? $client->getCase($this->publicatieKenmerk, true)
            : null;
    }
}
