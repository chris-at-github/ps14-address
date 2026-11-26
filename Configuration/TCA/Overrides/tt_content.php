<?php

declare(strict_types=1);

use Ps14\Foundation\Service\TcaService;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

(static function (): void {
    $languageFile = 'LLL:EXT:ps14_address/Resources/Private/Language/locallang_tca.xlf:';

    // -----------------------------------------------------------------------------------------------------------------
    // Inhaltselement Adresse: ein Datensatz aus tt_address, Optionen in der FlexForm
    ExtensionManagementUtility::addRecordType(
        [
            'label' => $languageFile . 'address.title',
            'description' => $languageFile . 'address.description',
            'value' => 'ps14_address',
            'icon' => 'ps14-module-address',
            'group' => 'default',
        ],
        TcaService::getShowitem(
            ['general', 'appearance', 'language', 'access', 'categories', 'notes', 'extended'],
            ['general' => '--palette--;;general, --palette--;;headers, pi_flexform,']
        ),
        [
            'columnsOverrides' => [
                'pi_flexform' => [
                    'label' => $languageFile . 'address.flexform',
                    'config' => [
                        'ds' => 'FILE:EXT:ps14_address/Configuration/FlexForms/Address.xml',
                    ],
                ],
                // Ansichten: Der Wert steuert das Partial Content/Address/Layout/<Variante>
                'tx_foundation_variant' => [
                    'config' => [
                        'items' => [
                            ['label' => $languageFile . 'address.variant.default', 'value' => 'default'],
                            ['label' => $languageFile . 'address.variant.imprint', 'value' => 'imprint'],
                        ],
                    ],
                ],
            ],
        ]
    );
})();
