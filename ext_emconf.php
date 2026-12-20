<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Record Edit Mode',
    'description' => 'Klassische Bearbeitung im Backend-Formular statt Kontext-Panel – für alle Benutzer einstellbar.',
    'category' => 'be',
    'author' => 'Angelo Previtali',
    'author_email' => 'info@web-arts.ch',
    'state' => 'stable',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '14.3.0-14.4.99',
            'backend' => '14.3.0-14.4.99',
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'WebArts\\RecordEditMode\\' => 'Classes/',
        ],
    ],
];
