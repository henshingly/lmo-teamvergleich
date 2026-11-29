<?php

/**
 * Team comparison addon: symbol in the schedule (included by lmo-showprogram.php).
 * Expects $file, $stats, $teams, $teama, $teamb, $j, $i.
 */

require_once PATH_TO_ADDONDIR . '/stats/functions.php';

if (!empty($stats)) {
    echo '&nbsp;' . tvCompareLink(substr($file, 0, -4), $teams[$teama[$j][$i]], $teams[$teamb[$j][$i]]);
} else {
    echo '&nbsp;';
}
