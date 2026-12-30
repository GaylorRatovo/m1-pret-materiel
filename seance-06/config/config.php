<?php
const RACINE = __DIR__ . '/..';
const NOM_APPLICATION = 'Prêt de matériel';

if (!defined('DB_FILE')) {
    define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
}
