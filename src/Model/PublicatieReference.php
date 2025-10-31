<?php

namespace DMT\Insolvency\Model;

use Closure;
use DMT\Insolvency\Client;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/cir01')]
#[JMS\XmlRoot(name: 'publicatieKenmerk', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
/** @property null|Insolvente $insolvente */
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
