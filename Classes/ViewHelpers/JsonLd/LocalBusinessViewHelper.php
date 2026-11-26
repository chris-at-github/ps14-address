<?php

declare(strict_types=1);

namespace Ps14\Address\ViewHelpers\JsonLd;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Resource\FileInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Gibt eine Adresse aus dem AddressProcessor als strukturierte Daten (schema.org LocalBusiness) aus.
 *
 * Oeffnungszeiten werden nur aufgenommen, wenn sie zur uebergebenen Art (Kategorie) gehoeren.
 *
 * Beispiel:
 *   <ad:jsonLd.localBusiness address="{address}" openingHoursCategory="{flexform.openingHoursCategory}" />
 */
final class LocalBusinessViewHelper extends AbstractViewHelper
{
    /**
     * @var bool
     */
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('address', 'array', 'Address from the AddressProcessor', true);
        $this->registerArgument('openingHoursCategory', 'int', 'Category (uid) of the opening hours to include', false, 0);
    }

    public function render(): string
    {
        /** @var array<string, mixed> $address */
        $address = $this->arguments['address'];

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => 'LocalBusiness' . (int)($address['uid'] ?? 0),
        ];

        $this->addValue($data, 'name', $address['name'] ?? '');
        $this->addValue($data, 'description', $this->toPlainText((string)($address['description'] ?? '')));
        $this->addValue($data, 'image', $this->getImageUrl($address['images'][0] ?? null));
        $this->addValue($data, 'telephone', $address['phone'] ?? '');
        $this->addValue($data, 'email', $address['email'] ?? '');

        $data['address'] = [
            '@type' => 'PostalAddress',
            'addressLocality' => trim(($address['zip'] ?? '') . ' ' . ($address['city'] ?? '')),
            'addressCountry' => (string)($address['country'] ?? ''),
            'streetAddress' => trim((string)($address['address'] ?? '')),
        ];

        if (empty($address['latitude']) === false && empty($address['longitude']) === false) {
            $data['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $address['latitude'],
                'longitude' => $address['longitude'],
            ];
        }

        $specifications = $this->getOpeningHoursSpecifications(
            is_array($address['openingHours'] ?? null) ? $address['openingHours'] : [],
            (int)$this->arguments['openingHoursCategory']
        );

        if ($specifications !== []) {
            $data['openingHoursSpecification'] = $specifications;
        }

        return '<script type="application/ld+json">'
            . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR)
            . '</script>';
    }

    /**
     * @param array<string, mixed> $data
     */
    private function addValue(array &$data, string $key, mixed $value): void
    {
        if (is_scalar($value) && (string)$value !== '') {
            $data[$key] = (string)$value;
        }
    }

    /**
     * RTE-Text als einzeiliger Klartext: Tags durch Leerzeichen ersetzen, Entities aufloesen
     */
    private function toPlainText(string $html): string
    {
        $text = html_entity_decode(strip_tags((string)preg_replace('/<[^>]+>/', ' $0', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string)preg_replace('/\s+/u', ' ', $text));
    }

    /**
     * @param array<int, mixed> $openingHours
     * @return list<array<string, mixed>>
     */
    private function getOpeningHoursSpecifications(array $openingHours, int $category): array
    {
        $specifications = [];

        foreach ($openingHours as $openingHour) {
            if (is_array($openingHour) === false || (int)($openingHour['category'] ?? 0) !== $category) {
                continue;
            }

            $days = array_map(ucfirst(...), is_array($openingHour['days'] ?? null) ? $openingHour['days'] : []);

            $specifications[] = [
                '@type' => 'OpeningHoursSpecification',
                'opens' => (string)($openingHour['openAt'] ?? ''),
                'closes' => (string)($openingHour['closeAt'] ?? ''),
                // Bei nur einem Tag ein String, sonst eine Liste (wie Google-Beispiele)
                'dayOfWeek' => count($days) === 1 ? $days[0] : $days,
            ];
        }

        return $specifications;
    }

    private function getImageUrl(mixed $file): string
    {
        if ($file instanceof FileInterface === false) {
            return '';
        }

        $url = (string)$file->getPublicUrl();
        $request = $this->renderingContext->getAttribute(ServerRequestInterface::class);
        $normalizedParams = $request->getAttribute('normalizedParams');

        if (str_starts_with($url, '/') && $normalizedParams instanceof NormalizedParams) {
            return rtrim($normalizedParams->getSiteUrl(), '/') . $url;
        }

        return $url;
    }
}
