<?php

namespace DMT\Insolvency\Model;

use Closure;
use DateTime;
use DMT\Insolvency\Client;
use JMS\Serializer\Annotation as JMS;

#[JMS\XmlNamespace(uri: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
#[JMS\XmlRoot(name: 'verslag', namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
/** @property null|Document $report */
class Verslag implements ConstructWithClientInterface
{
    use LazyLoadingPropertyTrait;

    #[JMS\SerializedName('insolventienummer')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $insolventienummer = null;

    #[JMS\SerializedName('rechtbank')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $rechtbank = null;

    #[JMS\SerializedName('publicatiedatumVerslag')]
    #[JMS\Type("DateTime<'Y-m-d\\TH:i:sP'>")]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|DateTime $publicatiedatumVerslag = null;

    #[JMS\SerializedName('kenmerk')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $kenmerk = null;

    #[JMS\SerializedName('titel')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|string $titel = null;

    #[JMS\SerializedName('eindverslag')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'http://www.rechtspraak.nl/namespaces/inspubber01')]
    public null|bool $eindverslag = null;

    #[JMS\SerializedName('uri')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    public null|string $uri = null;

    #[JMS\ReadOnlyProperty]
    private null|Closure|Document $report;

    public function __construct(Client $client)
    {
        $this->report = fn() => $this->kenmerk ? $client->getReport($this->kenmerk) : null;
    }
}
