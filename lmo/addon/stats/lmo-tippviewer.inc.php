<?php

/**
 * Team comparison addon: symbol in the tipp viewer (included by lmo-tippviewer.php).
 * Expects $stats (array), $liga (array), $teama (array), $teamb (array), $i.
 */

require_once PATH_TO_ADDONDIR . '/stats/functions.php';

if (!empty($stats[$i])) {
    echo '&nbsp;' . tvCompareLink((string)$liga[$i], (string)$teama[$i], (string)$teamb[$i]);
} else {
    echo '&nbsp;';
}
