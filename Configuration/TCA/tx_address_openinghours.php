<?php

declare(strict_types=1);

$languageFile = 'LLL:EXT:ps14_address/Resources/Private/Language/locallang_tca.xlf:';

$days = [];

foreach (['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day) {
    $days[] = ['label' => $languageFile . 'opening-hours.days.' . $day, 'value' => $day];
}

return [
    'ctrl' => [
        'title' => $languageFile . 'opening-hours',
        'label' => 'days_title',
        'label_alt' => 'days, open_at, close_at',
        'label_alt_force' => true,
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'sortby' => 'sorting',
        'delete' => 'deleted',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'translationSource' => 'l10n_source',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'hideTable' => true,
        'iconfile' => 'EXT:ps14_address/Resources/Public/Icons/ps14-module-address.svg',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'columns' => [
        'address' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'days' => [
            'label' => $languageFile . 'opening-hours.days',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectCheckBox',
                'items' => $days,
                'minitems' => 1,
            ],
        ],
        'days_title' => [
            'label' => $languageFile . 'opening-hours.days-title',
            'description' => $languageFile . 'opening-hours.days-title.description',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
            ],
        ],
        'open_at' => [
            'label' => $languageFile . 'opening-hours.open-at',
            'config' => [
                'type' => 'datetime',
                'format' => 'time',
                'dbType' => 'time',
            ],
        ],
        'close_at' => [
            'label' => $languageFile . 'opening-hours.close-at',
            'config' => [
                'type' => 'datetime',
                'format' => 'time',
                'dbType' => 'time',
            ],
        ],
        'category' => [
            'label' => $languageFile . 'opening-hours.category',
            'description' => $languageFile . 'opening-hours.category.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'itemsProcFunc' => \Ps14\Foundation\Service\TcaService::class . '->getCategoriesByIdentifier',
                'itemsProcConfig' => [
                    'identifier' => 'opening-hours-type',
                ],
                'default' => 0,
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => '
                --palette--;;days,
                --palette--;;time,
                category,
            --div--;core.form.tabs:language,
                --palette--;;language,
            --div--;core.form.tabs:access,
                hidden,
                --palette--;;access,
            ',
        ],
    ],
    'palettes' => [
        'days' => [
            'showitem' => 'days, --linebreak--, days_title',
        ],
        'time' => [
            'showitem' => 'open_at, close_at',
        ],
        'language' => [
            'showitem' => 'sys_language_uid, l10n_parent',
        ],
        'access' => [
            'showitem' => 'starttime, endtime',
        ],
    ],
];
