<?php

/**
 * Team comparison addon: symbol in the tipp league view (included by lmo-tippeditliga.php).
 * Expects $file, $stats, $teams, $teama, $teamb, $st, $i.
 */

require_once PATH_TO_ADDONDIR . '/stats/functions.php';

if (!empty($stats)) {
    echo '&nbsp;' . tvCompareLink(substr($file, 0, -4), $teams[$teama[$st - 1][$i]], $teams[$teamb[$st - 1][$i]]);
} else {
    echo '&nbsp;';
}
