<?php

/**
 * Team comparison addon: admin page to manage the ".stats" configuration of the leagues.
 * Included by lmo-adminmain.php (todo=stats).
 *
 * Views: overview of all leagues, edit form, preview of the archive leagues, delete confirmation.
 */

require_once __DIR__ . '/../../init.php';
require_once PATH_TO_ADDONDIR . '/stats/functions.php';

/**
 * Text of the addon language file (key without leading zeros).
 */
function tvT(int $key): string
{
    global $text;
    return tvH($text['stats'][$key] ?? ($text['stats'][sprintf('%03d', $key)] ?? ''));
}

/**
 * The folder "dfb" only holds key leagues for the DFB cup format (changing pairings), it is not
 * used by the team comparison.
 */
function tvIsExcluded(string $path): bool
{
    return preg_match('#^dfb(/|$)#i', str_replace('\\', '/', ltrim($path, '/'))) === 1;
}

/**
 * Names of all league files (without ".l98").
 *
 * @return array<int,string>
 */
function tvLeagueList(string $base): array
{
    $leagues = [];
    if (!is_dir($base)) {
        return $leagues;
    }
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($iterator as $item) {
        if ($item->isFile() && strtolower($item->getExtension()) === 'l98') {
            $relative = ltrim(str_replace('\\', '/', substr($item->getPathname(), strlen($base))), '/');
            if (!tvIsExcluded($relative)) {
                $leagues[] = substr($relative, 0, -4);
            }
        }
    }
    sort($leagues, SORT_NATURAL | SORT_FLAG_CASE);
    return $leagues;
}

/**
 * Archive folders: every sub folder of the league folder on all levels (the LMO archive
 * folders, e.g. "dfb", "dfb/2023" or "archiv/2023").
 *
 * @return array<int,string>
 */
function tvArchiveFolders(string $base): array
{
    $folders = [];
    if (!is_dir($base)) {
        return $folders;
    }
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
        if ($item->isDir()) {
            $folder = ltrim(str_replace('\\', '/', substr($item->getPathname(), strlen($base))), '/');
            if (!tvIsExcluded($folder)) {
                $folders[] = $folder;
            }
        }
    }
    sort($folders, SORT_NATURAL | SORT_FLAG_CASE);
    return $folders;
}

/**
 * Description of an archive folder (file dir-descr.txt of the LMO) or an empty string.
 */
function tvArchiveDescription(string $base, string $folder): string
{
    $file = $base . '/' . $folder . '/dir-descr.txt';
    $descr = is_file($file) ? (string)@file_get_contents($file) : '';
    return trim(preg_replace('/\s+/', ' ', strip_tags($descr)) ?? '');
}

/**
 * League files of an archive folder, relative to the league folder.
 *
 * @return array<int,string>
 */
function tvFindArchive(string $base, string $archive, string $direction): array
{
    $archive = trim(str_replace('\\', '/', $archive), '/');
    if ($archive === '' || strpos($archive, '..') !== false || tvIsExcluded($archive) || !is_dir($base . '/' . $archive)) {
        return [];
    }
    $found = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base . '/' . $archive, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $item) {
        if ($item->isFile() && strtolower($item->getExtension()) === 'l98') {
            $found[] = $archive . str_replace('\\', '/', substr($item->getPathname(), strlen($base . '/' . $archive)));
        }
    }
    if ($direction === 'asc') {
        sort($found);
    } else {
        rsort($found);
    }
    return $found;
}

/**
 * Symbol files in img/stats.
 *
 * @return array<int,string>
 */
function tvSymbolList(): array
{
    $symbols = [];
    foreach (scandir(PATH_TO_IMGDIR . '/stats') ?: [] as $entry) {
        if (preg_match('/^[A-Za-z0-9._\-]+\.(svg|png|gif|jpg)$/i', $entry)) {
            $symbols[] = $entry;
        }
    }
    return $symbols;
}

/**
 * Default values of a new configuration.
 *
 * @return array<string,string>
 */
function tvDefaults(): array
{
    return [
        'modus' => '1', 'template' => 'modern', 'tordummy' => '_', 'spieltageminus' => '', 'spieltageplus' => '',
        'pdf_verlinken' => '0', 'notizen_verlinken' => '0', 'spielberichte_verlinken' => '0',
        'pdf_symbol' => 'pdf.svg', 'note_symbol' => 'note.svg', 'gamereport_symbol' => 'gamereport.svg',
        'archiv_on' => '0', 'archiv' => '', 'sortdirection' => 'desc',
    ];
}

/**
 * Reads an existing ".stats" file.
 *
 * @return array<string,string>
 */
function tvReadStats(string $liga): array
{
    $values = tvDefaults();
    $file = PATH_TO_CONFIGDIR . '/stats/' . $liga . '.stats';
    $ini = is_file($file) ? parse_ini_file($file) : false;
    if (!is_array($ini)) {
        return $values;
    }
    foreach ($values as $key => $default) {
        if (isset($ini[$key]) && is_scalar($ini[$key])) {
            $values[$key] = (string)$ini[$key];
        }
    }
    $entries = [];
    for ($i = 2; isset($ini['liga' . $i]); $i++) {
        $entries[] = (string)$ini['liga' . $i];
    }
    if ($entries !== []) {
        $values['archiv_on'] = '1';
        $common = null;
        foreach ($entries as $entry) {
            $parts = explode('/', str_replace('\\', '/', dirname($entry)));
            if ($common === null) {
                $common = $parts;
                continue;
            }
            $length = 0;
            while ($length < count($common) && $length < count($parts) && $common[$length] === $parts[$length]) {
                $length++;
            }
            $common = array_slice($common, 0, $length);
        }
        $folder = implode('/', $common ?? []);
        if ($folder !== '' && $folder !== '.') {
            $values['archiv'] = $folder;
        }
        $sorted = $entries;
        sort($sorted);
        $values['sortdirection'] = $entries === $sorted ? 'asc' : 'desc';
    }
    return $values;
}

/**
 * Validates the form data.
 *
 * @param array<string,mixed> $post
 * @param array<int,string>   $templates
 * @param array<int,string>   $symbols
 * @param array<int,string>   $archives
 * @return array{0:array<string,string>,1:array<int,string>} values and error messages
 */
function tvCheckPost(array $post, array $templates, array $symbols, array $archives): array
{
    $values = tvDefaults();
    $errors = [];
    $values['modus'] = (string)($post['modus'] ?? '1') === '2' ? '2' : '1';
    $values['template'] = in_array((string)($post['template'] ?? ''), $templates, true) ? (string)$post['template'] : 'modern';
    $dummy = preg_replace('/[\x00-\x1F"]/u', '', trim((string)($post['tordummy'] ?? '_')));
    $values['tordummy'] = $dummy === '' || mb_strlen((string)$dummy) > 3 ? '_' : (string)$dummy;
    foreach (['spieltageminus', 'spieltageplus'] as $field) {
        $value = trim((string)($post[$field] ?? ''));
        if ($value !== '' && (!ctype_digit($value) || (int)$value > 99)) {
            $errors[] = $field;
            $value = '';
        }
        $values[$field] = $value;
    }
    foreach (['pdf_verlinken', 'notizen_verlinken', 'spielberichte_verlinken'] as $field) {
        $values[$field] = (string)($post[$field] ?? '0') === '1' ? '1' : '0';
    }
    foreach (['pdf_symbol', 'note_symbol', 'gamereport_symbol'] as $field) {
        $values[$field] = in_array((string)($post[$field] ?? ''), $symbols, true) ? (string)$post[$field] : tvDefaults()[$field];
    }
    $values['archiv_on'] = (string)($post['archiv_on'] ?? '0') === '1' ? '1' : '0';
    $values['archiv'] = in_array((string)($post['archiv'] ?? ''), $archives, true) ? (string)$post['archiv'] : '';
    $values['sortdirection'] = (string)($post['sortdirection'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
    if ($values['archiv_on'] === '1' && $values['archiv'] === '') {
        $values['archiv_on'] = '0';
    }
    return [$values, $errors];
}

/**
 * Writes the ".stats" file.
 *
 * @param array<string,string> $values
 */
function tvWriteStats(string $liga, array $values, string $base): bool
{
    $lines = [
        '[config]',
        'modus=' . $values['modus'],
        'template="' . $values['template'] . '"',
        'tordummy="' . $values['tordummy'] . '"',
        'spieltageminus=' . $values['spieltageminus'],
        'spieltageplus=' . $values['spieltageplus'],
        'pdf_verlinken=' . $values['pdf_verlinken'],
        'notizen_verlinken=' . $values['notizen_verlinken'],
        'spielberichte_verlinken=' . $values['spielberichte_verlinken'],
        'pdf_symbol="' . $values['pdf_symbol'] . '"',
        'note_symbol="' . $values['note_symbol'] . '"',
        'gamereport_symbol="' . $values['gamereport_symbol'] . '"',
        '',
        '[Viewer Ligen]',
        'liga1=' . $liga . '.l98',
    ];
    if ($values['archiv_on'] === '1') {
        $i = 1;
        foreach (tvFindArchive($base, $values['archiv'], $values['sortdirection']) as $path) {
            if ($path === $liga . '.l98') {
                continue;
            }
            $i++;
            $lines[] = 'liga' . $i . '=' . $path;
        }
    }
    $dir = PATH_TO_CONFIGDIR . '/stats';
    $target = $dir . '/' . $liga . '.stats';
    if (!is_dir(dirname($target))) {
        mkdir(dirname($target), 0755, true);
    }
    return file_put_contents($target, implode("\r\n", $lines) . "\r\n", LOCK_EX) !== false;
}

/**
 * Radio buttons yes/no.
 */
function tvYesNo(string $name, string $value): string
{
    global $text;
    return '<input type="radio" name="' . $name . '" value="1"' . ($value === '1' ? ' checked' : '') . '> ' . tvH($text[181])
        . '&nbsp;&nbsp;<input type="radio" name="' . $name . '" value="0"' . ($value === '1' ? '' : ' checked') . '> ' . tvH($text[182]);
}

/**
 * Select field for a symbol with preview.
 *
 * @param array<int,string> $symbols
 */
function tvSymbolSelect(string $name, string $value, array $symbols): string
{
    $html = '<select name="' . $name . '" onchange="document.getElementById(\'prev_' . $name . '\').src=\'' . URL_TO_IMGDIR . '/stats/\'+this.value">';
    foreach ($symbols as $symbol) {
        $html .= '<option' . ($symbol === $value ? ' selected' : '') . '>' . tvH($symbol) . '</option>';
    }
    return $html . '</select> <img id="prev_' . $name . '" src="' . URL_TO_IMGDIR . '/stats/' . tvH($value) . '" height="18" alt="">';
}

$tvBase = PATH_TO_LMO . '/' . $dirliga;
$tvLeagues = tvLeagueList($tvBase);
$tvArchives = tvArchiveFolders($tvBase);
$tvSymbols = tvSymbolList();
$tvTemplates = [];
foreach (glob(PATH_TO_TEMPLATEDIR . '/stats/*.tpl.php') ?: [] as $tvTemplateFile) {
    $tvTemplates[] = basename($tvTemplateFile, '.tpl.php');
}
$tvUrl = tvH($_SERVER['PHP_SELF']) . '?action=admin&amp;todo=stats';

$tvAction = (string)($_POST['stats_action'] ?? '');
$tvLiga = (string)($_POST['liga'] ?? $_GET['liga'] ?? '');
if ($tvLiga !== '' && !in_array($tvLiga, $tvLeagues, true)) {
    $tvLiga = '';
    $tvAction = '';
}
$tvValues = tvDefaults();
$tvMessage = '';

if ($tvAction === 'savecfg') {
    $tvMode = (string)($_POST['anzeige'] ?? 'overlay');
    $tvMode = in_array($tvMode, ['overlay', 'window', 'tab'], true) ? $tvMode : 'overlay';
    $tvWidth = max(300, min(2000, (int)($_POST['popup_breite'] ?? 700)));
    $tvHeight = max(200, min(2000, (int)($_POST['popup_hoehe'] ?? 500)));
    $tvContent = 'anzeige=' . $tvMode . "\npopup_breite=" . $tvWidth . "\npopup_hoehe=" . $tvHeight . "\n";
    if (file_put_contents(PATH_TO_CONFIGDIR . '/stats/cfg.txt', $tvContent) !== false) {
        $cfgarray['stats']['anzeige'] = $tvMode;
        $cfgarray['stats']['popup_breite'] = (string)$tvWidth;
        $cfgarray['stats']['popup_hoehe'] = (string)$tvHeight;
        $tvMessage = tvT(269) . ': ' . tvT(256);
    }
    $tvAction = '';
    $tvLiga = '';
}

if ($tvLiga !== '' && $tvAction === 'delete') {
    $tvFile = PATH_TO_CONFIGDIR . '/stats/' . $tvLiga . '.stats';
    if (is_file($tvFile) && unlink($tvFile)) {
        $tvMessage = tvH($tvLiga) . ' ' . tvT(255);
    }
    $tvLiga = '';
} elseif ($tvLiga !== '' && ($tvAction === 'save' || $tvAction === 'preview')) {
    [$tvValues, $tvErrors] = tvCheckPost($_POST, $tvTemplates, $tvSymbols, $tvArchives);
    if ($tvErrors === []) {
        if ($tvAction === 'preview' || ($tvValues['archiv_on'] === '1' && !isset($_POST['confirmed']))) {
            $tvAction = 'preview';
        } elseif (tvWriteStats($tvLiga, $tvValues, $tvBase)) {
            $tvMessage = tvH($tvLiga) . ' ' . tvT(256);
            $tvLiga = '';
            $tvAction = '';
        }
    } else {
        $tvMessage = '<span style="color:red">' . tvT(257) . '</span>';
        $tvAction = 'edit';
    }
} elseif ($tvLiga !== '' && isset($_GET['liga'])) {
    $tvValues = tvReadStats($tvLiga);
    $tvAction = (string)($_GET['do'] ?? 'edit') === 'delete' ? 'confirmdelete' : 'edit';
}

echo '<div style="text-align:center">';
echo '<h1>' . tvT(200) . '</h1>';
if ($tvMessage !== '') {
    echo '<p><b>' . $tvMessage . '</b></p>';
}

if ($tvLiga === '' || $tvAction === '') {
    // overview
    echo '<h3>' . tvT(240) . '</h3>';
    echo '<table style="margin:0 auto"><tr><th align="left">' . tvT(202) . '</th><th>' . tvT(241) . '</th><th>' . tvT(208) . '</th><th>' . tvT(211) . '</th><th colspan="2"></th></tr>';
    foreach ($tvLeagues as $tvName) {
        $tvExists = is_file(PATH_TO_CONFIGDIR . '/stats/' . $tvName . '.stats');
        $tvInfo = $tvExists ? tvReadStats($tvName) : [];
        echo '<tr><td align="left">' . tvH($tvName) . '</td>';
        echo '<td>' . ($tvExists ? tvT(242) : '<i>' . tvT(243) . '</i>') . '</td>';
        echo '<td>' . ($tvExists ? ($tvInfo['modus'] === '2' ? tvT(210) : tvT(209)) : '') . '</td>';
        echo '<td>' . ($tvExists ? tvH($tvInfo['template']) : '') . '</td>';
        echo '<td><a href="' . $tvUrl . '&amp;liga=' . rawurlencode($tvName) . '">' . ($tvExists ? tvT(244) : tvT(245)) . '</a></td>';
        echo '<td>' . ($tvExists ? '<a href="' . $tvUrl . '&amp;liga=' . rawurlencode($tvName) . '&amp;do=delete">' . tvT(246) . '</a>' : '') . '</td></tr>';
    }
    echo '</table>';

    [$tvWidth, $tvHeight] = tvPopupSize();
    $tvMode = tvDisplayMode();
    echo '<h3>' . tvT(269) . '</h3>';
    echo '<form action="' . $tvUrl . '" method="post"><input type="hidden" name="stats_action" value="savecfg"><table style="margin:0 auto">';
    echo '<tr><td align="right">' . tvT(263) . ':&nbsp;</td><td align="left"><select name="anzeige">';
    foreach (['overlay' => 264, 'window' => 265, 'tab' => 266] as $tvKey => $tvLabel) {
        echo '<option value="' . $tvKey . '"' . ($tvKey === $tvMode ? ' selected' : '') . '>' . tvT($tvLabel) . '</option>';
    }
    echo '</select></td></tr>';
    echo '<tr><td align="right">' . tvT(267) . ':&nbsp;</td><td align="left"><input type="text" name="popup_breite" size="5" value="' . $tvWidth . '"></td></tr>';
    echo '<tr><td align="right">' . tvT(268) . ':&nbsp;</td><td align="left"><input type="text" name="popup_hoehe" size="5" value="' . $tvHeight . '"></td></tr>';
    echo '<tr><td></td><td align="left"><input type="submit" value="' . tvT(251) . '"></td></tr></table></form>';
} elseif ($tvAction === 'confirmdelete') {
    echo '<p>' . tvH($tvLiga) . ': ' . tvT(254) . '</p>';
    echo '<form action="' . $tvUrl . '" method="post"><input type="hidden" name="liga" value="' . tvH($tvLiga) . '"><input type="hidden" name="stats_action" value="delete">';
    echo '<input type="submit" value="' . tvT(246) . '"> <input type="button" value="' . tvT(252) . '" onclick="location.href=\'' . $tvUrl . '\'"></form>';
} elseif ($tvAction === 'preview') {
    $tvFound = tvFindArchive($tvBase, $tvValues['archiv'], $tvValues['sortdirection']);
    echo '<h3>' . tvT(250) . ' (' . count($tvFound) . ')</h3>';
    echo $tvFound === [] ? '<p><i>' . tvT(259) . '</i></p>' : '<p style="text-align:left;display:inline-block">' . implode('<br>', array_map('tvH', $tvFound)) . '</p>';
    echo '<form action="' . $tvUrl . '" method="post"><input type="hidden" name="liga" value="' . tvH($tvLiga) . '"><input type="hidden" name="stats_action" value="save"><input type="hidden" name="confirmed" value="1">';
    foreach ($tvValues as $tvKey => $tvValue) {
        echo '<input type="hidden" name="' . tvH($tvKey) . '" value="' . tvH($tvValue) . '">';
    }
    echo '<input type="submit" value="' . tvT(251) . '"> <input type="button" value="' . tvT(252) . '" onclick="location.href=\'' . $tvUrl . '&amp;liga=' . rawurlencode($tvLiga) . '\'"></form>';
} else {
    // edit form
    ?>
<form action="<?php echo $tvUrl; ?>" method="post">
<input type="hidden" name="liga" value="<?php echo tvH($tvLiga); ?>">
<input type="hidden" name="stats_action" value="save">
<h3><?php echo tvT(247) . ': ' . tvH($tvLiga); ?></h3>
<table style="margin:0 auto">
  <tr><td align="right"><?php echo tvT(208); ?>:&nbsp;</td><td align="left"><input type="radio" name="modus" value="1"<?php echo $tvValues['modus'] === '2' ? '' : ' checked'; ?>> <?php echo tvT(209); ?>&nbsp;&nbsp;<input type="radio" name="modus" value="2"<?php echo $tvValues['modus'] === '2' ? ' checked' : ''; ?>> <?php echo tvT(210); ?></td></tr>
  <tr><td align="right"><?php echo tvT(211); ?>:&nbsp;</td><td align="left"><select name="template"><?php
    foreach ($tvTemplates as $tvTemplate) {
        echo '<option' . ($tvTemplate === $tvValues['template'] ? ' selected' : '') . '>' . tvH($tvTemplate) . '</option>';
    } ?></select></td></tr>
  <tr><td align="right"><?php echo tvT(212); ?>:&nbsp;</td><td align="left"><input type="text" name="tordummy" size="3" maxlength="3" value="<?php echo tvH($tvValues['tordummy']); ?>"></td></tr>
  <tr><td align="right"><?php echo tvT(215); ?>:&nbsp;</td><td align="left"><input type="text" name="spieltageminus" size="3" maxlength="2" inputmode="numeric" value="<?php echo tvH($tvValues['spieltageminus']); ?>"></td></tr>
  <tr><td align="right"><?php echo tvT(216); ?>:&nbsp;</td><td align="left"><input type="text" name="spieltageplus" size="3" maxlength="2" inputmode="numeric" value="<?php echo tvH($tvValues['spieltageplus']); ?>"> <small><?php echo tvT(262); ?></small></td></tr>
  <tr><td align="right"><?php echo tvT(217); ?>:&nbsp;</td><td align="left"><?php echo tvYesNo('pdf_verlinken', $tvValues['pdf_verlinken']); ?></td></tr>
  <tr><td align="right"><?php echo tvT(218); ?>:&nbsp;</td><td align="left"><?php echo tvYesNo('notizen_verlinken', $tvValues['notizen_verlinken']); ?></td></tr>
  <tr><td align="right"><?php echo tvT(219); ?>:&nbsp;</td><td align="left"><?php echo tvYesNo('spielberichte_verlinken', $tvValues['spielberichte_verlinken']); ?></td></tr>
  <tr><td align="right"><?php echo tvT(220); ?>:&nbsp;</td><td align="left"><?php echo tvSymbolSelect('pdf_symbol', $tvValues['pdf_symbol'], $tvSymbols); ?></td></tr>
  <tr><td align="right"><?php echo tvT(221); ?>:&nbsp;</td><td align="left"><?php echo tvSymbolSelect('note_symbol', $tvValues['note_symbol'], $tvSymbols); ?></td></tr>
  <tr><td align="right"><?php echo tvT(222); ?>:&nbsp;</td><td align="left"><?php echo tvSymbolSelect('gamereport_symbol', $tvValues['gamereport_symbol'], $tvSymbols); ?></td></tr>
  <tr><td align="right"><?php echo tvT(248); ?>:&nbsp;</td><td align="left"><?php echo tvYesNo('archiv_on', $tvValues['archiv_on']); ?></td></tr>
  <tr><td align="right"><?php echo tvT(249); ?>:&nbsp;</td><td align="left"><select name="archiv"><option value=""></option><?php
    foreach ($tvArchives as $tvArchive) {
        $tvDescr = tvArchiveDescription($tvBase, $tvArchive);
        echo '<option value="' . tvH($tvArchive) . '"' . ($tvArchive === $tvValues['archiv'] ? ' selected' : '') . '>' . tvH($tvArchive . ($tvDescr !== '' ? ' - ' . $tvDescr : '')) . '</option>';
    } ?></select></td></tr>
  <tr><td align="right"><?php echo tvT(204); ?>:&nbsp;</td><td align="left"><input type="radio" name="sortdirection" value="asc"<?php echo $tvValues['sortdirection'] === 'asc' ? ' checked' : ''; ?>> <?php echo tvT(205); ?>&nbsp;&nbsp;<input type="radio" name="sortdirection" value="desc"<?php echo $tvValues['sortdirection'] === 'asc' ? '' : ' checked'; ?>> <?php echo tvT(206); ?></td></tr>
</table>
<p><input type="submit" value="<?php echo tvT(251); ?>"> <input type="button" value="<?php echo tvT(252); ?>" onclick="location.href='<?php echo $tvUrl; ?>'"></p>
</form>
<?php
}
echo '</div><br>';
