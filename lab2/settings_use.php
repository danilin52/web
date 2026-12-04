<?php
spl_autoload_register();

use Singleton\Settings;

$settings = Settings::get();

$settings->items_per_page = 20;       // числовое значение
$settings->site_name      = 'MySite'; // строковое значение
$settings->debug_mode     = true;     // логическое значение

echo 'items_per_page: ' . $settings->items_per_page . '<br />';
echo 'site_name: '      . $settings->site_name      . '<br />';
echo 'debug_mode: '     . ($settings->debug_mode ? 'true' : 'false') . '<br />';
