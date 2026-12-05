<?php

/**
 * Team comparison addon for LigaManager Online - helper functions.
 *
 * Copyright (C) 2004 by HT, updated for PHP 8.2 - 8.4 by Henshingly.
 * This program is free software; you can redistribute it and/or modify it
 * under the terms of the GNU General Public License as published by the
 * Free Software Foundation; either version 2 of the License, or (at your
 * option) any later version.
 */

if (!defined('PATH_TO_ADDONDIR')) {
    exit;
}

/**
 * Escapes a string for HTML output.
 */
function tvH($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Returns the size of the overlay (max. width) and of the popup window from config/stats/cfg.txt.
 *
 * @return array{0:int,1:int} width and height
 */
function tvPopupSize(): array
{
    global $cfgarray;
    $width = (int)($cfgarray['stats']['popup_breite'] ?? 700);
    $height = (int)($cfgarray['stats']['popup_hoehe'] ?? 500);
    return [$width > 0 ? $width : 700, $height > 0 ? $height : 500];
}

/**
 * Returns how the comparison is opened: 'overlay' (dialog on the page), 'window' (popup window) or 'tab' (new tab).
 */
function tvDisplayMode(): string
{
    global $cfgarray;
    $mode = (string)($cfgarray['stats']['anzeige'] ?? 'overlay');
    return in_array($mode, ['overlay', 'window', 'tab'], true) ? $mode : 'overlay';
}

/**
 * JavaScript and CSS of the overlay dialog (sent only once per page).
 */
function tvOverlayScript(): string
{
    static $sent = false;
    if ($sent) {
        return '';
    }
    $sent = true;
    return <<<'HTML'
<style>
#tv-dialog{border:0;padding:0;border-radius:14px;background:transparent;overflow:visible;max-width:96vw;width:96vw}
#tv-dialog::backdrop{background:rgba(0,0,0,.55)}
#tv-dialog iframe{display:block;width:100%;border:0;border-radius:14px;background:Canvas;color-scheme:light dark}
#tv-dialog button{position:absolute;top:-14px;right:-14px;width:32px;height:32px;border-radius:50%;border:0;background:#fff;color:#111;font:20px/32px sans-serif;cursor:pointer;box-shadow:0 1px 6px rgba(0,0,0,.5);padding:0}
</style>
<script>
(function () {
    if (window.tvOverlayReady) { return; }
    window.tvOverlayReady = true;
    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a[data-tv-overlay]') : null;
        if (!a || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || typeof HTMLDialogElement === 'undefined') { return; }
        e.preventDefault();
        var d = document.getElementById('tv-dialog');
        if (d) { d.remove(); }
        d = document.createElement('dialog');
        d.id = 'tv-dialog';
        d.style.maxWidth = Math.max(300, parseInt(a.getAttribute('data-tv-width'), 10) || 700) + 'px';
        var f = document.createElement('iframe');
        f.style.height = '70vh';
        f.title = a.getAttribute('data-tv-title') || '';
        f.onload = function () {
            try {
                var b = f.contentDocument.body;
                var cs = f.contentWindow.getComputedStyle(b);
                var h = Math.ceil(b.offsetHeight + parseFloat(cs.marginTop) + parseFloat(cs.marginBottom));
                f.style.height = Math.min(h, Math.round(window.innerHeight * 0.9)) + 'px';
            } catch (err) { }
        };
        f.src = a.href;
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Close');
        b.textContent = '\u00d7';
        b.onclick = function () { d.close(); };
        d.appendChild(f);
        d.appendChild(b);
        d.addEventListener('click', function (ev) { if (ev.target === d) { d.close(); } });
        d.addEventListener('close', function () { d.remove(); });
        document.body.appendChild(d);
        d.showModal();
    });
}());
</script>
HTML;
}

/**
 * Returns the <img> tag of a team icon or an empty string if there is none.
 *
 * @param string $size 'small' or 'big'
 */
function tvTeamIcon(string $team, string $size = 'small', int $width = 0): string
{
    if (!function_exists('findImage') || !defined('CLASSLIB_IMG_TYPES')) {
        return '';
    }
    $attributes = ' alt="' . tvH($team) . '" loading="lazy"';
    if ($width > 0) {
        $attributes .= ' width="' . $width . '"';
    }
    foreach (const_array(CLASSLIB_IMG_TYPES) as $extension) {
        $html = findImage($team, '/teams/' . $size . '/', $extension, $attributes, '');
        if (is_string($html) && strncmp($html, '<img', 4) === 0) {
            return trim($html);
        }
    }
    return '';
}

/**
 * Checks the league parameter (name of a league file without extension,
 * archive sub folders are allowed) and returns it or an empty string.
 */
function tvCleanLiga(string $liga): string
{
    $liga = trim(str_replace('\\', '/', $liga));
    if ($liga === '' || strlen($liga) > 200 || strpos($liga, '..') !== false || $liga[0] === '/') {
        return '';
    }
    if (!preg_match('/^[\p{L}\p{N} _\-.\/()]+$/u', $liga)) {
        return '';
    }
    return $liga;
}

/**
 * Cleans a team name taken from the URL.
 */
function tvCleanTeam($value): string
{
    // the LMO core already HTML-escapes $_GET (e.g. "M'gladbach" arrives as "M&#39;gladbach")
    $value = is_string($value) ? trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '';
    $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '';
    return mb_substr($value, 0, 100, 'UTF-8');
}

/**
 * URL of the comparison page (HTML or PDF).
 */
function tvCompareUrl(string $liga, string $teamA, string $teamB, bool $pdf = false): string
{
    $query = ['a' => $teamA, 'b' => $teamB, 'c' => $liga];
    if ($pdf) {
        $query['pdf'] = 1;
    }
    return URL_TO_ADDONDIR . '/stats/stats.php?' . http_build_query($query, '', '&amp;', PHP_QUERY_RFC3986);
}

/**
 * Link to the comparison of two teams (overlay dialog, popup window or new tab, see cfg.txt).
 *
 * @param string $liga  league file name without ".l98"
 * @param string $style 'popup' (symbol with tooltip) or 'icon' (plain symbol for the KO view)
 */
function tvCompareLink(string $liga, string $teamA, string $teamB, string $style = 'popup'): string
{
    global $text;
    [$width, $height] = tvPopupSize();
    $teamA = trim(strip_tags($teamA));
    $teamB = trim(strip_tags($teamB));
    $url = tvCompareUrl($liga, $teamA, $teamB);
    $tip1 = $text['stats'][2] ?? '';
    $tip2 = $text['stats'][3] ?? '';
    $mode = tvDisplayMode();

    if ($mode === 'window') {
        $attributes = ' target="lmostats" onclick="' . "window.open(this.href,'lmostats','width=" . $width . ',height=' . $height
            . ",left=0,top=0,scrollbars=yes');return false;" . '"';
    } elseif ($mode === 'tab') {
        $attributes = ' target="_blank" rel="noopener"';
    } else {
        $attributes = ' target="_blank" rel="noopener" data-tv-overlay="1" data-tv-width="' . $width . '"'
            . ' data-tv-title="' . tvH($teamA . ' - ' . $teamB) . '"';
    }
    $script = $mode === 'overlay' ? tvOverlayScript() : '';

    if ($style === 'icon') {
        return $script . '<a href="' . $url . '"' . $attributes . ' title="' . tvH($tip1) . '">'
            . '<img src="' . URL_TO_IMGDIR . '/stats/comparison.svg" height="15" class="svg-no-style" border="0" alt="' . tvH($tip1) . '"></a>';
    }

    return $script . '<a href="' . $url . '"' . $attributes . '>'
        . '<span class="popup"><strong style="display:block;text-align:center">'
        . tvH($teamA) . '<br>' . tvTeamIcon($teamA) . '<br>-<br>' . tvTeamIcon($teamB) . '<br>' . tvH($teamB)
        . '</strong><br><br>' . tvH($tip1) . '<br>' . tvH($tip2) . '</span>'
        . '<img src="' . URL_TO_IMGDIR . '/stats/comparison.svg" width="15" border="0" alt="' . tvH($tip1) . '"></a>';
}

/**
 * Accepts only http(s) URLs and absolute or relative paths.
 */
function tvSafeUrl($url): string
{
    $url = trim((string)$url);
    if ($url === '' || !preg_match('#^(https?://|/|[A-Za-z0-9_][^:]*$)#i', $url)) {
        return '';
    }
    return $url;
}

/**
 * Evaluates one game for the team comparison.
 *
 * @return array{h:int,g:int,played:bool,hs:string,gs:string}
 */
function tvScore($partie, string $dummy): array
{
    $hs = (string)$partie->hToreString($dummy);
    $gs = (string)$partie->gToreString($dummy);
    return [
        'h' => (int)$hs,
        'g' => (int)$gs,
        'played' => ($hs !== $dummy && $gs !== $dummy),
        'hs' => $hs,
        'gs' => $gs,
    ];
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
 * League files of one or more archive folders (comma separated), relative to the league folder.
 * The folders keep their order, the files of each folder are sorted by name. Files listed in
 * $skip (e.g. the league itself) are left out.
 *
 * @param array<int,string> $skip
 * @return array<int,string>
 */
function tvArchiveEntries(string $base, string $archives, string $direction, array $skip = []): array
{
    $found = [];
    foreach (explode(',', $archives) as $archive) {
        foreach (tvFindArchive($base, $archive, $direction) as $path) {
            if (!in_array($path, $skip, true) && !in_array($path, $found, true)) {
                $found[] = $path;
            }
        }
    }
    return $found;
}

/**
 * Resolves an entry of the ".stats" file: relative to the league folder first, then relative to the
 * folder of the current league (the league file may have been moved into a sub folder).
 */
function tvResolveLigaEntry(string $entry, string $c, string $base): string
{
    $entry = ltrim(str_replace('\\', '/', $entry), '/');
    if (strpos($entry, '..') !== false || is_file($base . $entry) || is_file($base . '/' . $entry)) {
        return $entry;
    }
    $folder = dirname($c);
    if ($folder !== '.' && $folder !== '') {
        $candidate = $folder . '/' . $entry;
        if (is_file($base . $candidate) || is_file($base . '/' . $candidate)) {
            return $candidate;
        }
    }
    return $entry;
}

/**
 * Collects all data of the comparison of team $a and team $b.
 *
 * @param array<int,string> $ligen league files (index 1 is the current league)
 * @return array<string,mixed>
 */
function tvCollect(array $ligen, string $a, string $b, array $cfg, string $dirliga, array $text): array
{
    $dummy = (string)($cfg['tordummy'] ?? '_');
    $back = max(0, (int)($cfg['spieltageminus'] ?? 0));
    $ahead = max(0, (int)($cfg['spieltageplus'] ?? 0));
    $data = [
        'error' => '',
        'ligaName' => '',
        'table' => [],
        'upcoming' => ['a' => [], 'b' => []],
        'leagues' => [],
        'sum' => [],
    ];

    // current league: table position and upcoming games
    if (isset($ligen[1])) {
        $liga = new liga();
        if (!$liga->loadFile(PATH_TO_LMO . '/' . $dirliga . $ligen[1])) {
            $data['error'] = ($text['stats'][15] ?? '') . ' (' . $ligen[1] . ')';
            return $data;
        }
        $data['ligaName'] = $liga->name;
        $spTag = '';
        try {
            $table = $liga->calcTable($spTag);
        } catch (\Throwable $e) {
            // knock-out leagues have no table (the league library fails on an empty one)
            $table = [];
        }
        $pos = 0;
        foreach ($table as $row) {
            $pos++;
            $name = $row['team']->name;
            if ($name === $a || $name === $b) {
                $data['table'][] = [
                    'pos' => $pos,
                    'team' => $name,
                    'spiele' => $row['spiele'],
                    's' => $row['s'],
                    'u' => $row['u'],
                    'n' => $row['n'],
                    'pTor' => $row['pTor'],
                    'mTor' => $row['mTor'],
                    'pPkt' => $row['pPkt'],
                ];
            }
        }

        $current = $liga->aktuellerSpieltag();
        $nr = $current ? (int)$current->nr : 1;
        $start = max(1, $nr - $back);
        $end = min($nr + $ahead - 1, (int)$liga->spieltageCount());
        for ($day = $start; $day <= $end; $day++) {
            $spieltag = $liga->spieltagForNumber($day);
            if (!$spieltag) {
                continue;
            }
            foreach ($spieltag->partien as $partie) {
                $home = $partie->heim->name ?? '';
                $guest = $partie->gast->name ?? '';
                foreach (['a' => $a, 'b' => $b] as $key => $team) {
                    if ($home !== $team && $guest !== $team) {
                        continue;
                    }
                    $data['upcoming'][$key][] = [
                        'datum' => $partie->datumString('__.__.'),
                        'zeit' => $partie->zeitString('__:__ '),
                        'opponent' => $home === $team ? $guest : $home,
                        'home' => $home === $team,
                        'tore' => $partie->hToreString($dummy) . ' : ' . $partie->gToreString($dummy),
                        'ende' => $partie->spielEndeString($text),
                    ];
                }
            }
        }
    }

    // all leagues (current league and archive): direct comparisons
    $sum = [
        'h' => ['s' => 0, 'u' => 0, 'n' => 0, 'p' => 0, 'm' => 0],
        'a' => ['s' => 0, 'u' => 0, 'n' => 0, 'p' => 0, 'm' => 0],
    ];
    $high = ['HeimsiegA' => [1, 0], 'GastsiegB' => [1, 0], 'GastsiegA' => [1, 0], 'HeimsiegB' => [1, 0]];
    foreach ($ligen as $index => $file) {
        $liga = new liga();
        if (!$liga->loadFile(PATH_TO_LMO . '/' . $dirliga . $file)) {
            if ($index > 1) {
                continue;
            }
            $data['error'] = ($text['stats'][15] ?? '') . ' (' . $file . ')';
            return $data;
        }
        $entry = ['name' => $liga->name, 'matches' => []];
        foreach ($liga->partien as $partie) {
            $home = $partie->heim->name ?? '';
            $guest = $partie->gast->name ?? '';
            if ($home === $a && $guest === $b) {
                $side = 'h';   // team a plays at home
            } elseif ($home === $b && $guest === $a) {
                $side = 'a';   // team a plays away
            } else {
                continue;
            }
            $score = tvScore($partie, $dummy);
            $row = [
                'datum' => $partie->datumString('__.__.____'),
                'zeit' => $partie->zeitString('__:__ '),
                'heim' => $home,
                'heimMittel' => $partie->heim->mittel ?? '',
                'heimKurz' => $partie->heim->kurz ?? '',
                'gast' => $guest,
                'gastMittel' => $partie->gast->mittel ?? '',
                'gastKurz' => $partie->gast->kurz ?? '',
                'tore' => $score['hs'] . ' : ' . $score['gs'],
                'ende' => $partie->spielEndeString($text),
                'report' => tvSafeUrl($partie->reportUrl),
                'note' => trim((string)$partie->notiz),
                'high' => [],
                'win' => $score['played'] ? ($score['h'] > $score['g'] ? 'h' : ($score['h'] < $score['g'] ? 'g' : '')) : '',
            ];
            // highest wins (home game of team a / team b at home in the return game)
            $diff = $score['h'] - $score['g'];
            if ($side === 'h') {
                $keys = [['HeimsiegA', $diff, $score['h']], ['GastsiegB', -$diff, $score['g']]];
            } else {
                $keys = [['GastsiegA', -$diff, $score['g']], ['HeimsiegB', $diff, $score['h']]];
            }
            foreach ($keys as [$name, $value, $goals]) {
                if ($value > $high[$name][0] || ($value === $high[$name][0] && $goals > $high[$name][1])) {
                    $high[$name] = [$value, $goals];
                    $row['high'][$name] = strncmp($name, 'Heim', 4) === 0
                        ? $score['hs'] . ':' . $score['gs']
                        : $score['gs'] . ':' . $score['hs'];
                }
            }
            if ($score['played']) {
                $mine = $side === 'h' ? $score['h'] : $score['g'];
                $theirs = $side === 'h' ? $score['g'] : $score['h'];
                $result = $mine > $theirs ? 's' : ($mine < $theirs ? 'n' : 'u');
                $sum[$side][$result]++;
            }
            $sum[$side]['p'] += $side === 'h' ? $score['h'] : $score['g'];
            $sum[$side]['m'] += $side === 'h' ? $score['g'] : $score['h'];
            $entry['matches'][] = $row;
        }
        $entry['sort'] = tvLeagueDate($entry['matches']);
        $data['leagues'][] = $entry;
    }
    if (isset($cfg['sortdirection'])) {
        // newest (or oldest) league first by the date of the games, not by the file name
        $ascending = (string)$cfg['sortdirection'] === 'asc';
        usort($data['leagues'], static function (array $x, array $y) use ($ascending): int {
            if ($x['sort'] === '' || $y['sort'] === '') {
                return ($x['sort'] === '' ? 1 : 0) <=> ($y['sort'] === '' ? 1 : 0);
            }
            return $ascending ? strcmp($x['sort'], $y['sort']) : strcmp($y['sort'], $x['sort']);
        });
    }

    $total = [
        's' => $sum['h']['s'] + $sum['a']['s'],
        'u' => $sum['h']['u'] + $sum['a']['u'],
        'n' => $sum['h']['n'] + $sum['a']['n'],
        'p' => $sum['h']['p'] + $sum['a']['p'],
        'm' => $sum['h']['m'] + $sum['a']['m'],
    ];
    $total['spiele'] = $total['s'] + $total['u'] + $total['n'];
    $sum['h']['spiele'] = $sum['h']['s'] + $sum['h']['u'] + $sum['h']['n'];
    $sum['a']['spiele'] = $sum['a']['s'] + $sum['a']['u'] + $sum['a']['n'];
    $data['sum'] = ['total' => $total, 'home' => $sum['h'], 'away' => $sum['a']];
    return $data;
}

/**
 * Latest game date of a league as sortable string (Y-m-d) or an empty string.
 *
 * @param array<int,array<string,mixed>> $matches
 */
function tvLeagueDate(array $matches): string
{
    $latest = '';
    foreach ($matches as $match) {
        if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', (string)($match['datum'] ?? ''), $m)) {
            $date = $m[3] . '-' . $m[2] . '-' . $m[1];
            if ($date > $latest) {
                $latest = $date;
            }
        }
    }
    return $latest;
}

/**
 * HTML table row.
 *
 * @param array<int,array{0:string,1?:string,2?:bool}> $cells [html, align, bold]
 */
function tvRow(array $cells, string $class = 'Zeilenklasse'): string
{
    $html = '        <tr class="' . $class . '">' . "\n";
    foreach ($cells as $cell) {
        $align = $cell[1] ?? 'center';
        $content = !empty($cell[2]) ? '<b>' . $cell[0] . '</b>' : $cell[0];
        $html .= '          <td style="text-align:' . $align . '">' . $content . "</td>\n";
    }
    return $html . "        </tr>\n";
}

/**
 * Prepares text for the PDF library (rospdf expects UTF-8, HTML entities are resolved).
 */
function tvPdfText($value): string
{
    return html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
