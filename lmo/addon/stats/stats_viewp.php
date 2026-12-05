<?php

/**
 * Team comparison addon: PDF view.
 *
 * Included by stats.php. Uses the R&OS PDF class (rospdf) 0.12.67.
 * PDF Addon for LMO 4 for Team comparison, Copyright (C) 2004 by Torsten Hofmann.
 * Updated for PHP 8.2 - 8.4 by Henshingly.
 *
 * PDF class: https://github.com/rospdf/
 *
 * REMOVING OR CHANGING THE COPYRIGHT NOTICES IS NOT ALLOWED!
 */

if (!defined('PATH_TO_ADDONDIR')) {
    exit;
}

require_once PATH_TO_ADDONDIR . '/classlib/classes/pdf/Cezpdf.php';

$tv_data = tvCollect($fav_liga, $a, $b, $multi_cfgarray, $dirliga, $text);

if ($tv_data['error'] !== '') {
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>PDF</title></head><body>'
        . tvH($tv_data['error']) . '</body></html>';
    return;
}

$t = static function ($value): string {
    return tvPdfText($value);
};

$pdf = new Cezpdf();
$pdf->ezSetMargins(70, 70, 50, 50);
$pdf->selectFont(PATH_TO_ADDONDIR . '/classlib/classes/pdf/fonts/Helvetica.afm');
$all = $pdf->openObject();
$pdf->saveState();
$pdf->setStrokeColor(0, 0, 0, 1);
$pdf->setColor(0, 0, 0);
$pdf->addText(100, 824, 15, $t($text['stats'][20]));
$pdf->addText(390, 824, 10, date('d.m.Y - G:i:s') . $t($text['stats'][31]));
$pdf->line(60, 820, 535, 820);
$pdf->addText(100, 800, 15, $t($text['stats'][13]));
$pdf->addText(100, 780, 15, $t($a . ' ' . $text['stats'][6] . ' ' . $b));
$pdf->line(60, 25, 535, 25);
$pdf->addText(80, 14, 6, $t(strip_tags(TEAM_VERGLEICH)));
$pdf->addText(450, 14, 6, $t(strip_tags(VERSlON)));
$pdf->restoreState();
$pdf->closeObject();
$pdf->addObject($all, 'all');

// table positions of both teams
$centered = ['justification' => 'center'];
$rows = [];
foreach ($tv_data['table'] as $row) {
    $rows[] = [
        'Pos' => $row['pos'],
        'Team' => $t($row['team']),
        'Spiele' => $row['spiele'],
        'S' => $row['s'],
        'U' => $row['u'],
        'N' => $row['n'],
        'Tore' => $row['pTor'] . ' : ' . $row['mTor'],
        'pPkt' => $row['pPkt'],
    ];
}
$columns = [
    'Pos' => $t($text[577]),
    'Team' => $t($text[281]),
    'Spiele' => $t($text[63]),
    'S' => $t($text['stats'][23]),
    'U' => $t($text['stats'][24]),
    'N' => $t($text['stats'][25]),
    'Tore' => $t($text[38]),
    'pPkt' => $t($text['stats'][34]),
];
$options = ['cols' => [
    'Pos' => $centered, 'Team' => ['justification' => 'left'], 'Spiele' => $centered, 'S' => $centered,
    'U' => $centered, 'N' => $centered, 'Tore' => $centered, 'pPkt' => $centered,
]];
if ($rows !== []) {
    $pdf->ezTable($rows, $columns, $t($text['stats'][30] . ' ' . $tv_data['ligaName']), $options);
}

// summary
$sum = $tv_data['sum'];
$label = [$t($text[281]), $t($text['stats'][22]), $t($text['stats'][23]), $t($text['stats'][24]), $t($text['stats'][25]), $t($text['stats'][26])];
$lines = [
    [$a, 'total', false], [$text['stats'][27], 'home', false], [$text['stats'][28], 'away', false],
    [$b, 'total', true], [$text['stats'][27], 'away', true], [$text['stats'][28], 'home', true],
];
$stat = [];
foreach ($lines as [$name, $block, $swap]) {
    $s = $sum[$block];
    $stat[] = [
        $label[0] => $t($name),
        $label[1] => $s['spiele'],
        $label[2] => $swap ? $s['n'] : $s['s'],
        $label[3] => $s['u'],
        $label[4] => $swap ? $s['s'] : $s['n'],
        $label[5] => $swap ? $s['m'] . ' : ' . $s['p'] : $s['p'] . ' : ' . $s['m'],
    ];
}
$statOptions = ['cols' => [
    $label[0] => ['justification' => 'right'], $label[1] => $centered, $label[2] => $centered,
    $label[3] => $centered, $label[4] => $centered, $label[5] => $centered,
]];
$pdf->ezText(' ', 10);
$pdf->ezTable($stat, '', $t($text['stats'][8]), $statOptions);

// special facts
$specialRows = [];
foreach (tvSpecialRows($tv_data['special'] ?? [], $a, $b, $text) as [$specialLabel, $specialValue]) {
    $specialRows[] = ['l' => $t($specialLabel), 'v' => $t($specialValue)];
}
if ($specialRows !== []) {
    $pdf->ezText(' ', 10);
    $pdf->ezTable($specialRows, ['l' => '', 'v' => ''], $t($text['stats'][40] ?? 'Special facts'), [
        'showHeadings' => 0,
        'cols' => ['l' => ['justification' => 'left', 'width' => 200], 'v' => ['justification' => 'left', 'width' => 270]],
    ]);
}

// previous meetings, one table per league (the leagues are already sorted)
$meetingColumns = [
    'd' => $t($text['stats'][35]),
    'h' => $t($text['stats'][32]),
    'e' => $t($text['stats'][36]),
    'g' => $t($text['stats'][33]),
];
$meetingOptions = ['cols' => [
    'd' => $centered + ['width' => 70], 'h' => ['justification' => 'left', 'width' => 165],
    'e' => $centered + ['width' => 65], 'g' => ['justification' => 'left', 'width' => 165],
]];
$meetingHeading = true;
foreach ($tv_data['leagues'] as $league) {
    if ($league['matches'] === []) {
        continue;
    }
    $meetings = [];
    foreach ($league['matches'] as $game) {
        $meetings[] = [
            'd' => $t($game['datum']),
            'h' => $game['win'] === 'h' ? '<b>' . $t($game['heim']) . '</b>' : $t($game['heim']),
            'e' => $t(trim($game['tore'] . ' ' . $game['ende'])),
            'g' => $game['win'] === 'g' ? '<b>' . $t($game['gast']) . '</b>' : $t($game['gast']),
        ];
    }
    // keep the table of a league on one page: title + heading row + games (about 16 points each)
    $needed = 40 + (count($meetings) + 1) * 16 + ($meetingHeading ? 40 : 0);
    if ($pdf->y - $needed < $pdf->ez['bottomMargin']) {
        $pdf->ezNewPage();
    }
    if ($meetingHeading) {
        $pdf->ezText('', 15);
        $pdf->ezText($t($text['stats'][4]), 12, ['justification' => 'center']);
        $meetingHeading = false;
    }
    $pdf->ezText('', 8);
    $pdf->ezTable($meetings, $meetingColumns, $t($league['name']), $meetingOptions);
}

// upcoming games
foreach (['a' => $a, 'b' => $b] as $key => $team) {
    $games = [];
    foreach ($tv_data['upcoming'][$key] as $game) {
        $games[] = [
            $t($text['stats'][35]) => $game['datum'],
            $t($text[281]) => $t($game['opponent']),
            '' => $t($game['home'] ? $text[73] : $text[74]),
            $t($text['stats'][36]) => $t(trim($game['tore'] . ' ' . $game['ende'])),
        ];
    }
    if ($games !== []) {
        $pdf->ezText('', 15);
        $pdf->ezTable($games, '', $t($text['stats'][29] . ' ' . $team), '');
    }
}

$fileName = str_replace(' ', '_', $text['stats'][29]) . '_' . str_replace(' ', '_', $a) . '_'
    . str_replace(' ', '_', $text['stats'][17]) . '_' . str_replace(' ', '_', $b) . '.pdf';
$fileName = preg_replace('/[^A-Za-z0-9._\-]/', '_', (string)iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $fileName));
$pdf->ezStream(['Content-Disposition' => $fileName]);
exit;
