<?php

/**
 * Team comparison addon: HTML view.
 *
 * Included by stats.php. Expects $template, $a, $b, $c, $fav_liga, $multi_cfgarray, $text, $dirliga.
 */

if (!defined('PATH_TO_ADDONDIR')) {
    exit;
}

$tv_start = microtime(true);
$tv_cfg = $multi_cfgarray;
$tv_data = tvCollect($fav_liga, $a, $b, $tv_cfg, $dirliga, $text);

if ($tv_data['error'] !== '') {
    $template->setVariable('Statistik', '<p style="color:red">' . tvH($tv_data['error']) . '</p>');
    return;
}

$tv_table = '<table class="tv-table" style="width:95%;margin:0 auto">' . "\n";
$tv_table .= '        <tr><td class="vTitle" style="text-align:center" colspan="8">' . tvH($text['stats'][30]) . "</td></tr>\n";
$tv_table .= tvRow([
    ['', 'left'],
    [tvH($text[281]), 'left', true],
    [tvH($text['stats'][22]), 'center', true],
    [tvH($text['stats'][23]), 'center', true],
    [tvH($text['stats'][24]), 'center', true],
    [tvH($text['stats'][25]), 'center', true],
    [tvH($text['stats'][26]), 'center', true],
    [tvH($text['stats'][34]), 'center', true],
], 'vZeilenklasse');
foreach ($tv_data['table'] as $row) {
    $tv_table .= tvRow([
        [tvH($row['pos']), 'left'],
        [tvH($row['team']), 'left'],
        [tvH($row['spiele'])],
        [tvH($row['s'])],
        [tvH($row['u'])],
        [tvH($row['n'])],
        [tvH($row['pTor'] . ':' . $row['mTor'])],
        [tvH($row['pPkt'])],
    ]);
}
$tv_table .= "      </table>";
$template->setVariable('Tabelle', $tv_data['table'] === [] ? '' : $tv_table);

// upcoming games of both teams
foreach (['a' => [$a, 'Spiela'], 'b' => [$b, 'Spielb']] as $key => [$team, $variable]) {
    $html = '<table class="tv-table" style="width:95%;margin:0 auto">' . "\n";
    $html .= '        <tr><td class="vTitle" style="text-align:center" colspan="4">' . tvH($text['stats'][29] . ' ' . $team) . "</td></tr>\n";
    $html .= tvRow([
        [tvH($text['stats'][35]), 'left', true],
        [tvH($text[281]), 'center', true],
        ['', 'center'],
        [tvH($text['stats'][26]), 'center', true],
    ], 'vZeilenklasse');
    foreach ($tv_data['upcoming'][$key] as $game) {
        $html .= tvRow([
            [tvH($game['datum'] . ' ' . $game['zeit'] . ' ' . $text['stats'][31])],
            [tvH($game['opponent'])],
            [$game['home'] ? '<strong>' . tvH($text['stats'][27]) . '</strong>' : tvH($text['stats'][28])],
            [tvH($game['tore'])],
        ]);
    }
    $template->setVariable($variable, $tv_data['upcoming'][$key] === [] ? '' : $html . "      </table>\n");
}

// direct comparisons per league
foreach (['HeimsiegA', 'GastsiegA', 'HeimsiegB', 'GastsiegB'] as $tv_name) {
    $template->setVariable($tv_name, '-');
}
$tv_report_on = (string)($tv_cfg['spielberichte_verlinken'] ?? '0') === '1';
$tv_note_on = (string)($tv_cfg['notizen_verlinken'] ?? '0') === '1';
$tv_icon_dir = URL_TO_IMGDIR . '/stats/';
$template->setCurrentBlock();
$template->setVariable([
    'Teama' => tvH($a),
    'Teamb' => tvH($b),
    'IconHeim' => tvTeamIcon($a, 'small', 24),
    'IconHeimBig' => tvTeamIcon($a, 'big', 48),
    'IconGast' => tvTeamIcon($b, 'small', 24),
    'IconGastBig' => tvTeamIcon($b, 'big', 48),
]);
foreach ($tv_data['leagues'] as $league) {
    if ($league['matches'] === []) {
        continue;
    }
    $template->setCurrentBlock('Liga');
    $template->setVariable('Liganame', tvH($league['name']));
    $template->setVariable('Teama', tvH($a));
    $template->setVariable('Teamb', tvH($b));
    $template->setVariable('IconHeim', tvTeamIcon($a, 'small', 24));
    $template->setVariable('IconHeimBig', tvTeamIcon($a, 'big', 48));
    $template->setVariable('IconGast', tvTeamIcon($b, 'small', 24));
    $template->setVariable('IconGastBig', tvTeamIcon($b, 'big', 48));
    $template->setCurrentBlock('Inhalt');
    foreach ($league['matches'] as $game) {
        $template->setVariable('Spielbericht', '&nbsp;');
        $template->setVariable('Notiz', '&nbsp;');
        $template->setVariable('Datum', tvH($game['datum']));
        $template->setVariable('Uhr', tvH($game['zeit'] . ' ' . $text['stats'][31]));
        $template->setVariable('Liganame', tvH($league['name']));
        $template->setVariable('Heim', tvH($game['heim']));
        $template->setVariable('HeimMittel', tvH($game['heimMittel']));
        $template->setVariable('HeimKurz', tvH($game['heimKurz']));
        $template->setVariable('Gast', tvH($game['gast']));
        $template->setVariable('GastMittel', tvH($game['gastMittel']));
        $template->setVariable('GastKurz', tvH($game['gastKurz']));
        $template->setVariable('Tore', tvH($game['tore']));
        $template->setVariable('SpielEnde', tvH($game['ende']));
        $template->setVariable('KlasseHeim', $game['win'] === 'h' ? 'win' : '');
        $template->setVariable('KlasseGast', $game['win'] === 'g' ? 'win' : '');
        foreach ($game['high'] as $name => $value) {
            $template->setVariable($name, tvH($value));
        }
        if ($game['report'] !== '') {
            $link = '&nbsp;';
            if ($tv_report_on) {
                $title = tvH($text['stats'][10] . ' (' . $text['stats'][12] . ')');
                $link = '<a href="' . tvH($game['report']) . '" target="_blank" rel="noopener" title="' . $title . '">'
                    . '<img src="' . $tv_icon_dir . tvH($tv_cfg['gamereport_symbol'] ?? 'gamereport.svg') . '" width="15" border="0" alt="' . $title . '"></a>';
            }
            $template->setVariable('Spielbericht', $link);
        }
        if ($game['note'] !== '') {
            $note = '&nbsp;';
            if ($tv_note_on) {
                $note = '<a href="#" title="' . tvH($game['note']) . '" onclick="return false;"><span class="popup">'
                    . nl2br(tvH($game['note'])) . ' </span><img src="' . $tv_icon_dir . tvH($tv_cfg['note_symbol'] ?? 'note.svg')
                    . '" width="15" border="0" alt="' . tvH($game['note']) . '"></a>';
            }
            $template->setVariable('Notiz', $note);
        }
        $template->parseCurrentBlock();
    }
    $template->parse('Liga');
}

// summary
$tv_sum = $tv_data['sum'];
$tv_stat = '<table class="tv-table" style="width:95%;margin:0 auto">' . "\n";
$tv_stat .= '        <tr><td class="vTitle" style="text-align:center" colspan="6">' . tvH($text['stats'][20]) . "</td></tr>\n";
$tv_stat .= tvRow([
    [tvH($text[281]), 'right', true],
    [tvH($text['stats'][22]), 'center', true],
    [tvH($text['stats'][23]), 'center', true],
    [tvH($text['stats'][24]), 'center', true],
    [tvH($text['stats'][25]), 'center', true],
    [tvH($text['stats'][26]), 'center', true],
], 'vZeilenklasse');
$tv_lines = [
    [$a, 'total', false], [$text['stats'][27], 'home', false], [$text['stats'][28], 'away', false],
    [$b, 'total', true], [$text['stats'][27], 'away', true], [$text['stats'][28], 'home', true],
];
foreach ($tv_lines as [$label, $block, $swap]) {
    $s = $tv_sum[$block];
    $tv_stat .= tvRow([
        [tvH($label), 'right'],
        [$s['spiele']],
        [$swap ? $s['n'] : $s['s']],
        [$s['u']],
        [$swap ? $s['s'] : $s['n']],
        [$swap ? $s['m'] . ' : ' . $s['p'] : $s['p'] . ' : ' . $s['m']],
    ]);
}
$template->setVariable('Statistik', $tv_stat . "      </table>");

// special facts: last game, series, highest wins, most goals
$tv_special = tvSpecialRows($tv_data['special'] ?? [], $a, $b, $text);
$tv_special_html = '';
if ($tv_special !== []) {
    $tv_special_html = '<table class="tv-table" style="width:95%;margin:0 auto">' . "\n";
    $tv_special_html .= '        <tr><td class="vTitle" style="text-align:center" colspan="2">' . tvH($text['stats'][40] ?? 'Special facts') . "</td></tr>\n";
    foreach ($tv_special as [$tv_label, $tv_value]) {
        $tv_special_html .= tvRow([[tvH($tv_label), 'left', true], [nl2br(tvH($tv_value), false), 'left']]);
    }
    $tv_special_html .= "      </table>";
}
$template->setVariable('Besonderheiten', $tv_special_html);

// balance bar (wins of team a / draws / wins of team b)
$tv_total = $tv_sum['total'];
$tv_games = max(1, (int)$tv_total['spiele']);
$tv_none = (int)$tv_total['spiele'] === 0;
$template->setVariable('KlasseLeer', $tv_none ? 'tv-empty' : '');
$template->setVariable('KeineBegegnung', $tv_none ? tvH($text['stats'][270] ?? '') : '');
$template->setVariable('SiegeA', (string)$tv_total['s']);
$template->setVariable('Unentschieden', (string)$tv_total['u']);
$template->setVariable('SiegeB', (string)$tv_total['n']);
$template->setVariable('ProzentA', (string)round($tv_total['s'] / $tv_games * 100, 1));
$template->setVariable('ProzentU', (string)round($tv_total['u'] / $tv_games * 100, 1));
$template->setVariable('ProzentB', (string)round($tv_total['n'] / $tv_games * 100, 1));
$template->setVariable('ToreA', (string)$tv_total['p']);
$template->setVariable('ToreB', (string)$tv_total['m']);

$tv_pdf = '&nbsp;';
if ((string)($tv_cfg['pdf_verlinken'] ?? '0') === '1') {
    $title = tvH($text['stats'][11] . ' (' . $text['stats'][12] . ')');
    $tv_pdf = '<a href="' . tvCompareUrl($c, $a, $b, true) . '" target="_blank" title="' . $title . '"><img src="'
        . tvH(tvSymbolUrl((string)($tv_cfg['pdf_symbol'] ?? 'pdf.svg'))) . '" width="15" border="0" alt="' . $title . '"></a>';
}
$template->setVariable('Pdf', $tv_pdf);
$template->setVariable('Lang', tvH($text[798] ?? 'en'));
$template->setVariable('Text', tvH($text['stats'][4]));
$template->setVariable('TextHigh', tvH($text['stats'][37] ?? ''));
$template->setVariable('TextTeam', tvH($text[281] ?? ''));
$template->setVariable('TextHighHome', tvH($text['stats'][38] ?? ''));
$template->setVariable('TextHighAway', tvH($text['stats'][39] ?? ''));
$template->setVariable('Text1', tvH($text['stats'][5]));
$template->setVariable('Text2', tvH($text['stats'][6]));
$template->setVariable('VERSION', TEAM_VERGLEICH);
$template->setVariable('VERSIONa', VERSIONA);
$tv_translator = trim(($text['stats'][60] ?? '') . ' ' . ($text['stats'][61] ?? ''));
$template->setVariable('SPRACHE', stripos($tv_translator, 'YOUR NAME') !== false ? '' : tvH($tv_translator));
$template->setVariable('Dauer', tvH($text['stats'][16] . ':' . round(microtime(true) - $tv_start, 4)));
