<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

(static function (): void {
    $languageFile = 'LLL:EXT:ps14_address/Resources/Private/Language/locallang_tca.xlf:';

    ExtensionManagementUtility::addTCAcolumns('tt_address', [
        'tx_address_additional_description' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.additional-description',
            'description' => $languageFile . 'tt_address.additional-description.description',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'ps14Default',
            ],
        ],
        'tx_address_maps_link' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.maps-link',
            'description' => $languageFile . 'tt_address.maps-link.description',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['url'],
                'size' => 40,
            ],
        ],
        'tx_address_directors' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.directors',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'tx_address_commercial_register' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.commercial-register',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 2,
                'eval' => 'trim',
            ],
        ],
        'tx_address_registered_office' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.registered-office',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'tx_address_vat_number' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.vat-number',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'tx_address_opening_hours' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.opening-hours',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_address_openinghours',
                'foreign_field' => 'address',
                'foreign_sortby' => 'sorting',
                'appearance' => [
                    'collapseAll' => true,
                    'levelLinksPosition' => 'top',
                    'useSortable' => true,
                    'showSynchronizationLink' => true,
                    'showPossibleLocalizationRecords' => true,
                    'showAllLocalizationLink' => true,
                ],
            ],
        ],
        'tx_address_opening_hours_description' => [
            'exclude' => true,
            'label' => $languageFile . 'tt_address.opening-hours-description',
            'description' => $languageFile . 'tt_address.opening-hours-description.description',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'ps14Default',
            ],
        ],
    ]);

    $GLOBALS['TCA']['tt_address']['palettes']['address_legal'] = [
        'label' => $languageFile . 'tt_address.palette.legal',
        'showitem' => 'tx_address_directors, tx_address_vat_number, --linebreak--, tx_address_registered_office, --linebreak--, tx_address_commercial_register',
    ];

    $GLOBALS['TCA']['tt_address']['palettes']['address_opening_hours'] = [
        'showitem' => 'tx_address_opening_hours, --linebreak--, tx_address_opening_hours_description',
    ];

    // Zusatzbeschreibung unter der Beschreibung, Link zur Karte bei den Koordinaten
    ExtensionManagementUtility::addToAllTCAtypes('tt_address', 'tx_address_additional_description', '', 'after:description');
    ExtensionManagementUtility::addFieldsToPalette('tt_address', 'coordinates', '--linebreak--, tx_address_maps_link', 'after:longitude');

    // Rechtliche Angaben (Impressum) im Tab Kontakt, Oeffnungszeiten als eigener Tab vor "Sprache"
    ExtensionManagementUtility::addToAllTCAtypes('tt_address', '--palette--;;address_legal', '', 'after:--palette--;;organization');

    $languageTab = '--div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,';
    $openingHoursTab = '--div--;' . $languageFile . 'tt_address.tab.opening-hours, --palette--;;address_opening_hours,' . PHP_EOL . '            ';

    foreach ($GLOBALS['TCA']['tt_address']['types'] as $type => $configuration) {
        $showitem = (string)($configuration['showitem'] ?? '');

        $GLOBALS['TCA']['tt_address']['types'][$type]['showitem'] = str_contains($showitem, $languageTab)
            ? str_replace($languageTab, $openingHoursTab . $languageTab, $showitem)
            : $showitem . ', ' . $openingHoursTab;
    }
})();
