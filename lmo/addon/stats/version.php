<?php

require_once __DIR__ . '/../../init.php';
require_once PATH_TO_ADDONDIR . '/stats/ini.php';
require_once PATH_TO_ADDONDIR . '/stats/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Version</title>
<style>
body { font-family: Verdana, Arial, sans-serif; font-size: 10pt; margin: 2em; }
table { border-collapse: collapse; margin: 0 auto; }
th, td { border: 1px solid #000; padding: .4em .8em; text-align: left; }
th { background: #eee; }
</style>
</head>
<body>
<table>
  <tr><th colspan="2">Version Control<br><small><?php echo TEAM_VERGLEICH; ?> <?php echo VERSIONA; ?></small></th></tr>
  <tr><td>Installed version</td><td><?php echo tvH(VERSION); ?></td></tr>
  <tr><td>Installed in</td><td><small><?php echo tvH(PATH_TO_ADDONDIR . '/stats'); ?></small></td></tr>
</table>
</body>
</html>
