<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Ps14 Address',
    'description' => 'Extends tt_address with legal data and opening hours and adds an address content element with JSON-LD.',
    'category' => 'fe',
    'author' => 'Christian Pschorr',
    'author_email' => 'pschorr.christian@gmail.com',
    'author_company' => '',
    'state' => 'alpha',
    'version' => '14.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '14.0.0-14.99.99',
            'fluid_styled_content' => '14.0.0-14.99.99',
            'tt_address' => '10.0.0-10.99.99',
            'ps14_foundation' => '14.0.0-14.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
