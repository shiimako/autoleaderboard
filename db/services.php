<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'block_autoleaderboard_get_leaderboard' => [
        // BARIS-BARIS INI BERUBAH:
        'classname'   => 'block_autoleaderboard_external', // Arahkan ke class baru kita.
        'methodname'  => 'get_leaderboard_data',
        'classpath'   => 'blocks/autoleaderboard/externallib.php', // Arahkan ke file baru kita.
        'description' => 'Fetch leaderboard data for a course/group.',
        'type'        => 'read',
        'ajax'        => true,
    ]
];