<?php

declare(strict_types=1);

namespace Ps14\Address\DataProcessing;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;
use TYPO3\CMS\Frontend\Resource\FileCollector;

/**
 * Laedt einen Datensatz aus tt_address in der aktuellen Sprache, inklusive Bilder und Oeffnungszeiten.
 *
 * Ergebnis (Variable aus "as", Standard "address"): die Felder des Datensatzes, dazu
 * - images: Dateireferenzen aus "image"
 * - openingHours: Liste [uid, days (Wochentage, englisch), title, openAt, closeAt (H:i), category (uid)]
 * - openingHoursGrouped: Oeffnungszeiten nach Art gruppiert [category (uid, title), items]
 *
 * Beispiele:
 *   // Inhaltselement
 *   dataProcessing.20 = Ps14\Address\DataProcessing\AddressProcessor
 *   dataProcessing.20.uid.data = flexform: pi_flexform:address
 *
 *   // Seite (z. B. Footer)
 *   dataProcessing.170 = Ps14\Address\DataProcessing\AddressProcessor
 *   dataProcessing.170 {
 *     uid = {$address.provider}
 *     as = provider
 *   }
 */
final readonly class AddressProcessor implements DataProcessorInterface
{
    public function __construct(
        private ConnectionPool $connectionPool,
    ) {}

    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $as = (string)$cObj->stdWrapValue('as', $processorConfiguration, 'address');
        // Gruppenfeld: "112" oder "tt_address_112"
        $uid = (int)preg_replace('/^tt_address_/', '', (string)$cObj->stdWrapValue('uid', $processorConfiguration, ''));

        $processedData[$as] = $uid > 0 ? $this->findAddress($uid) : null;

        return $processedData;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findAddress(int $uid): ?array
    {
        $row = $this->findRecord('tt_address', $uid);

        if ($row === null) {
            return null;
        }

        $fileCollector = GeneralUtility::makeInstance(FileCollector::class);
        $fileCollector->addFilesFromRelation('tt_address', 'image', $row);

        $openingHours = $this->findOpeningHours((int)$row['uid']);

        // Koordinaten als Zahl (DECIMAL liefert "50.97784000")
        foreach (['latitude', 'longitude'] as $coordinate) {
            $row[$coordinate] = is_numeric($row[$coordinate] ?? null) ? (float)$row[$coordinate] : null;
        }

        return $row + [
            'images' => $fileCollector->getFiles(),
            'openingHours' => $openingHours,
            'openingHoursGrouped' => $this->groupOpeningHours($openingHours),
        ];
    }

    /**
     * Datensatz der Standardsprache mit Overlay der aktuellen Sprache. Verweist die Auswahl auf eine Uebersetzung
     * (z. B. englisches Inhaltselement mit englischer Adresse), wird vom Original ausgegangen.
     *
     * @return array<string, mixed>|null
     */
    private function findRecord(string $table, int $uid): ?array
    {
        $row = $this->fetchRecord($table, $uid);
        $parent = (int)($row['l10n_parent'] ?? 0);

        if ($row !== null && (int)$row['sys_language_uid'] > 0 && $parent > 0) {
            $row = $this->fetchRecord($table, $parent);
        }

        return $row === null ? null : $this->getPageRepository()->getLanguageOverlay($table, $row);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchRecord(string $table, int $uid): ?array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder->setRestrictions(GeneralUtility::makeInstance(FrontendRestrictionContainer::class));

        $row = $queryBuilder
            ->select('*')
            ->from($table)
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)))
            ->executeQuery()
            ->fetchAssociative();

        return $row === false ? null : $row;
    }

    /**
     * @return list<array{uid: int, days: list<string>, title: string, openAt: string, closeAt: string, category: int}>
     */
    private function findOpeningHours(int $addressUid): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tx_address_openinghours');
        $queryBuilder->setRestrictions(GeneralUtility::makeInstance(FrontendRestrictionContainer::class));

        $rows = $queryBuilder
            ->select('*')
            ->from('tx_address_openinghours')
            ->where(
                $queryBuilder->expr()->eq('address', $queryBuilder->createNamedParameter($addressUid, Connection::PARAM_INT)),
                $queryBuilder->expr()->in('sys_language_uid', [0, -1])
            )
            ->orderBy('sorting')
            ->executeQuery()
            ->fetchAllAssociative();

        $openingHours = [];

        foreach ($rows as $row) {
            $row = $this->getPageRepository()->getLanguageOverlay('tx_address_openinghours', $row);

            if ($row === null) {
                continue;
            }

            $openingHours[] = [
                'uid' => (int)$row['uid'],
                'days' => GeneralUtility::trimExplode(',', (string)$row['days'], true),
                'title' => (string)$row['days_title'],
                'openAt' => substr((string)$row['open_at'], 0, 5),
                'closeAt' => substr((string)$row['close_at'], 0, 5),
                'category' => (int)$row['category'],
            ];
        }

        return $openingHours;
    }

    /**
     * @param list<array{uid: int, days: list<string>, title: string, openAt: string, closeAt: string, category: int}> $openingHours
     * @return list<array{category: array{uid: int, title: string}, items: list<array<string, mixed>>}>
     */
    private function groupOpeningHours(array $openingHours): array
    {
        $groups = [];

        foreach ($openingHours as $openingHour) {
            $category = $openingHour['category'];

            if (isset($groups[$category]) === false) {
                $categoryRow = $category > 0 ? $this->findRecord('sys_category', $category) : null;

                $groups[$category] = [
                    'category' => [
                        'uid' => $category,
                        'title' => (string)($categoryRow['title'] ?? ''),
                    ],
                    'items' => [],
                ];
            }

            $groups[$category]['items'][] = $openingHour;
        }

        return array_values($groups);
    }

    private function getPageRepository(): PageRepository
    {
        return GeneralUtility::makeInstance(PageRepository::class);
    }
}
