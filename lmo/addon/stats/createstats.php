<?php

/**
 * Team comparison addon: admin page to create the ".stats" configuration of a league.
 * Included by lmo-adminmain.php (todo=stats).
 */

require_once __DIR__ . '/../../init.php';
require_once PATH_TO_ADDONDIR . '/stats/functions.php';

$tvBase = PATH_TO_LMO . '/' . $dirliga;

// league archive folders
$tvArchiveOptions = '';
if (is_dir($tvBase . '/archiv')) {
    foreach (scandir($tvBase . '/archiv') ?: [] as $entry) {
        if ($entry[0] !== '.' && is_dir($tvBase . '/archiv/' . $entry)) {
            $tvArchiveOptions .= '<option>' . tvH('archiv/' . $entry) . '</option>';
        }
    }
}

// leagues
$tvLeagues = [];
foreach (scandir($tvBase) ?: [] as $entry) {
    if (is_file($tvBase . '/' . $entry) && strtolower(pathinfo($entry, PATHINFO_EXTENSION)) === 'l98') {
        $tvLeagues[] = pathinfo($entry, PATHINFO_FILENAME);
    }
}
$tvLeagueOptions = '';
foreach ($tvLeagues as $tvLeague) {
    $tvLeagueOptions .= '<option>' . tvH($tvLeague) . '</option>';
}

// templates
$tvTemplates = [];
foreach (glob(PATH_TO_TEMPLATEDIR . '/stats/*.tpl.php') ?: [] as $tvTemplateFile) {
    $tvTemplates[] = basename($tvTemplateFile, '.tpl.php');
}
$tvTemplateOptions = '';
foreach ($tvTemplates as $tvTemplate) {
    $tvTemplateOptions .= '<option>' . tvH($tvTemplate) . '</option>';
}

/**
 * Creates the ".stats" file.
 *
 * @return string name of the league or an empty string on errors
 */
function tvWriteStats(array $post, array $leagues, array $templates, string $base): string
{
    global $dirliga;

    $liganame = (string)($post['liganame'] ?? '');
    if (!in_array($liganame, $leagues, true)) {
        return '';
    }
    $archive = trim((string)($post['archiv'] ?? ''));
    if ($archive !== '' && (strpos($archive, '..') !== false || !is_dir($base . '/' . $archive))) {
        $archive = '';
    }
    $template = (string)($post['template'] ?? '');
    if (!in_array($template, $templates, true)) {
        $template = 'standard';
    }
    $text = static function (string $key, string $default = '') use ($post): string {
        $value = preg_replace('/[\x00-\x1F"]/u', '', (string)($post[$key] ?? $default));
        return trim((string)$value);
    };
    $symbol = static function (string $key, string $default) use ($post): string {
        $value = basename((string)($post[$key] ?? $default));
        return preg_match('/^[A-Za-z0-9._\-]+$/', $value) ? $value : $default;
    };
    $flag = static function (string $key) use ($post): int {
        return (string)($post[$key] ?? '0') === '1' ? 1 : 0;
    };
    $number = static function (string $key) use ($post): string {
        $value = trim((string)($post[$key] ?? ''));
        return ctype_digit($value) ? $value : '';
    };

    $lines = [
        '[config]',
        'modus=' . ((string)($post['modus'] ?? '1') === '2' ? 2 : 1),
        'template="' . $template . '"',
        'tordummy="' . $text('tordummy', '_') . '"',
        'www="' . $text('www') . '"',
        'bild="' . $symbol('bild', 'logo.png') . '"',
        'spieltageminus=' . $number('spieltageminus'),
        'spieltageplus=' . $number('spieltageplus'),
        'pdf_verlinken=' . $flag('pdf_verlinken'),
        'notizen_verlinken=' . $flag('notizen_verlinken'),
        'spielberichte_verlinken=' . $flag('spielberichte_verlinken'),
        'pdf_symbol="' . $symbol('pdf_symbol', 'pdf.svg') . '"',
        'note_symbol="' . $symbol('note_symbol', 'note.svg') . '"',
        'gamereport_symbol="' . $symbol('gamereport_symbol', 'gamereport.svg') . '"',
        '',
        '[Viewer Ligen]',
        'liga1=' . $liganame . '.l98',
    ];

    if ($archive !== '') {
        $found = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($base . '/' . $archive, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $item) {
            if ($item->isFile() && strtolower($item->getExtension()) === 'l98') {
                $found[] = $archive . substr($item->getPathname(), strlen($base . '/' . $archive));
            }
        }
        if ((string)($post['sortdirection'] ?? 'desc') === 'asc') {
            sort($found);
        } else {
            rsort($found);
        }
        $i = 1;
        foreach ($found as $path) {
            $i++;
            $lines[] = 'liga' . $i . '=' . str_replace('\\', '/', $path);
        }
    }

    $dir = PATH_TO_CONFIGDIR . '/stats';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $result = file_put_contents($dir . '/' . $liganame . '.stats', implode("\r\n", $lines) . "\r\n", LOCK_EX);
    return $result === false ? '' : $liganame;
}

$tvAction = tvH($_SERVER['PHP_SELF']) . '?action=admin&amp;todo=stats';

if (!isset($_POST['createstats'])) {
    ?>
<form action="<?php echo $tvAction; ?>" method="post">
<table>
  <tr><td align="center" colspan="2"><h1><?php echo tvH($text['stats'][200]); ?></h1></td></tr>
  <tr><td align="center" colspan="2"><h3><?php echo tvH($text['stats'][201]); ?></h3></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][202]); ?>:&nbsp;</td><td><select name="liganame"><?php echo $tvLeagueOptions; ?></select></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][203]); ?>:&nbsp;</td><td><select name="archiv"><option value=""></option><?php echo $tvArchiveOptions; ?></select></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][204]); ?>:&nbsp;</td><td><input type="radio" name="sortdirection" value="asc"> <?php echo tvH($text['stats'][205]); ?>&nbsp;&nbsp;<input type="radio" name="sortdirection" value="desc" checked> <?php echo tvH($text['stats'][206]); ?></td></tr>
  <tr><td colspan="2">&nbsp;</td></tr>
  <tr><td align="center" colspan="2"><h3><?php echo tvH($text['stats'][207]); ?></h3></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][208]); ?>:&nbsp;</td><td><input type="radio" name="modus" value="1" checked> <?php echo tvH($text['stats'][209]); ?>&nbsp;&nbsp;<input type="radio" name="modus" value="2"> <?php echo tvH($text['stats'][210]); ?></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][211]); ?>:&nbsp;</td><td><select name="template"><?php echo $tvTemplateOptions; ?></select></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][212]); ?>:&nbsp;</td><td><input type="text" name="tordummy" value="_"></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][213]); ?>:&nbsp;</td><td><input type="text" name="www" value="<?php echo tvH($_SERVER['HTTP_HOST'] ?? ''); ?>"></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][214]); ?>:&nbsp;</td><td><input type="text" name="bild" value="logo.png"></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][215]); ?>:&nbsp;</td><td><input type="text" name="spieltageminus" inputmode="numeric" pattern="[0-9]*"></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][216]); ?>:&nbsp;</td><td><input type="text" name="spieltageplus" inputmode="numeric" pattern="[0-9]*"></td></tr>
<?php
    foreach (['pdf_verlinken' => 217, 'notizen_verlinken' => 218, 'spielberichte_verlinken' => 219] as $tvName => $tvKey) { ?>
  <tr><td align="right"><?php echo tvH($text['stats'][$tvKey]); ?>:&nbsp;</td><td><input type="radio" name="<?php echo $tvName; ?>" value="1"> <?php echo tvH($text[181]); ?>&nbsp;&nbsp;<input type="radio" name="<?php echo $tvName; ?>" value="0" checked> <?php echo tvH($text[182]); ?></td></tr>
<?php
    } ?>
  <tr><td align="right"><?php echo tvH($text['stats'][220]); ?>:&nbsp;</td><td><input type="text" name="pdf_symbol" value="pdf.svg"></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][221]); ?>:&nbsp;</td><td><input type="text" name="note_symbol" value="note.svg"></td></tr>
  <tr><td align="right"><?php echo tvH($text['stats'][222]); ?>:&nbsp;</td><td><input type="text" name="gamereport_symbol" value="gamereport.svg"></td></tr>
</table>
<input type="hidden" name="createstats" value="1">
<input type="submit" value="<?php echo tvH($text['stats'][227]); ?>">
</form><br><br>
<?php
} else {
    $tvName = tvWriteStats($_POST, $tvLeagues, $tvTemplates, $tvBase);
    if ($tvName !== '') {
        echo '<br><br>' . tvH($tvName . $text['stats'][225]);
    } else {
        echo '<br><br>' . tvH($text['stats'][15]);
    } ?><br><input type="button" onclick="location.href='<?php echo $tvAction; ?>'" value="<?php echo tvH($text[562]); ?>"><br><br>
<?php
}
