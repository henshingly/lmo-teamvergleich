<?php

/**
 * Team comparison addon: entry point (popup window).
 *
 * Call: stats.php?a=<team a>&b=<team b>&c=<league>[&pdf=1]
 */

require __DIR__ . '/../../init.php';
require_once PATH_TO_ADDONDIR . '/stats/ini.php';
require_once PATH_TO_ADDONDIR . '/stats/functions.php';
require_once PATH_TO_ADDONDIR . '/classlib/classes.php';

$a = tvCleanTeam($_GET['a'] ?? '');
$b = tvCleanTeam($_GET['b'] ?? '');
$c = tvCleanLiga((string)($_GET['c'] ?? ''));
$multi = $c;

if ($a === '' || $b === '' || $c === '') {
    http_response_code(400);
    exit(tvH($text['stats'][15] ?? 'Error'));
}

$multi_file = PATH_TO_CONFIGDIR . '/stats/' . $c . '.stats';
if (!is_file($multi_file) && strpos($c, '/') !== false) {
    // The league file was moved into a sub folder (e.g. at the end of the season): use the
    // configuration of the plain file name.
    $multi_file = PATH_TO_CONFIGDIR . '/stats/' . basename($c) . '.stats';
}
$config_dir = realpath(PATH_TO_CONFIGDIR . '/stats');
$config_real = realpath($multi_file);
if ($config_dir === false || $config_real === false || strpos($config_real, $config_dir . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(404);
    exit(tvH(($text['viewer'][55] ?? 'Error') . ': ' . $c . '.stats ' . ($text['viewer'][56] ?? '')));
}

$multi_cfgarray = parse_ini_file($config_real);
if ($multi_cfgarray === false) {
    http_response_code(500);
    exit;
}
$tv_archiv = trim((string)($multi_cfgarray['archiv'] ?? ''));
$tv_sort = (string)($multi_cfgarray['sortdirection'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
$multi_cfgarray += $main_cfgarray ?? [];

$fav_liga = [];
$i = 1;
while (isset($multi_cfgarray['liga' . $i])) {
    $fav_liga[$i] = tvResolveLigaEntry((string)$multi_cfgarray['liga' . $i], $c, PATH_TO_LMO . '/' . $dirliga);
    $i++;
}
if ($tv_archiv !== '' && isset($fav_liga[1])) {
    // archive folder(s): every league file in there is used, no need to list the files
    $fav_liga = [1 => $fav_liga[1]];
    foreach (tvArchiveEntries(PATH_TO_LMO . '/' . $dirliga, $tv_archiv, $tv_sort, [$fav_liga[1]]) as $tv_path) {
        $fav_liga[] = $tv_path;
    }
}
$anzahl_ligen = count($fav_liga);

$wantsPdf = ((int)($multi_cfgarray['modus'] ?? 1) === 2)
    || (isset($_GET['pdf']) && (string)($multi_cfgarray['pdf_verlinken'] ?? '0') === '1');

if ($wantsPdf) {
    require PATH_TO_ADDONDIR . '/stats/stats_viewp.php';
    exit;
}

$template_name = preg_replace('/[^A-Za-z0-9_\-]/', '', (string)($multi_cfgarray['template'] ?? 'modern'));
if ($template_name === '' || !is_file(PATH_TO_TEMPLATEDIR . '/stats/' . $template_name . '.tpl.php')) {
    $template_name = 'modern';
}
$template = new HTML_Template_IT(PATH_TO_TEMPLATEDIR . '/stats');
$template->loadTemplatefile($template_name . '.tpl.php');

// Theme of the LMO dark mode setting: visitor choice (cookie lmo_theme) or admin default; without dark mode the system setting applies
$tv_theme = 'auto';
if (!empty($darkmode_enabled)) {
    if (isset($darkmode_default) && in_array($darkmode_default, ['auto', 'light', 'dark'], true)) {
        $tv_theme = $darkmode_default;
    }
    if (isset($_COOKIE['lmo_theme']) && in_array($_COOKIE['lmo_theme'], ['auto', 'light', 'dark'], true)) {
        $tv_theme = $_COOKIE['lmo_theme'];
    }
}
$template->setVariable('Themeklasse', 'lmo-theme-' . $tv_theme);
$template->setVariable('LmoUrl', URL_TO_LMO);  // Bootstrap files of the LMO (help/assets/vendor/bootstrap)

header('Content-Type: text/html; charset=utf-8');
require PATH_TO_ADDONDIR . '/stats/stats_view.php';
$template->show();
