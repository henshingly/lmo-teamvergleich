<!DOCTYPE html>
<html lang="<!--Lang-->" class="<!--Themeklasse-->">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><!--Text--> <!--Teama--> - <!--Teamb--></title>
<style>
:root {
  --bg: #fff8c4;
  --fg: #111;
  --title-bg: #e0a800;
  --title-fg: #000;
  --row-head: #fffdf0;
  --row: #fdf0a8;
  --link: #7a5600;
  --border: #fff;
}
/* dark: automatic (system setting) unless forced to light, or forced dark (class set from the LMO dark mode setting) */
@media (prefers-color-scheme: dark) {
  :root:not(.lmo-theme-light) {
    --bg: #1d2230;
    --fg: #e8e8ee;
    --title-bg: #3b4a8a;
    --title-fg: #fff;
    --row-head: #2b3145;
    --row: #242a3b;
    --link: #8fb4ff;
    --border: #3a4258;
  }
}
:root.lmo-theme-dark {
  --bg: #1d2230;
  --fg: #e8e8ee;
  --title-bg: #3b4a8a;
  --title-fg: #fff;
  --row-head: #2b3145;
  --row: #242a3b;
  --link: #8fb4ff;
  --border: #3a4258;
}
* { box-sizing: border-box; }
body {
  margin: 0;
  padding: 8px;
  background: var(--bg);
  color: var(--fg);
  font-family: Verdana, Geneva, Arial, Helvetica, sans-serif;
  font-size: 13px;
}
table { border-collapse: collapse; width: 100%; color: var(--fg); }
td, th { padding: 3px 6px; vertical-align: middle; font-size: 12px; }
tr { border: 1px solid var(--border); }
img { vertical-align: middle; max-width: 100%; }
a { color: var(--link); text-decoration: none; }
a:hover { text-decoration: underline; }
a span.popup { display: none; }
a:hover span.popup {
  display: inline;
  position: absolute;
  width: 14em;
  margin: 1.5em 0 0 -4em;
  padding: .4em;
  background: var(--row-head);
  color: var(--fg);
  border: 1px solid var(--title-bg);
  z-index: 999;
  white-space: normal;
  text-align: center;
  text-decoration: none;
}
.vTitle {
  padding: 4px 6px;
  font-size: 13px;
  font-weight: bold;
  color: var(--title-fg);
  background: var(--title-bg);
  text-align: center;
}
.vRow { background: var(--title-bg); }
.vZeilenklasse { background: var(--row-head); }
.Zeilenklasse { background: var(--row); }
.vFooter { font-size: 10px; }
.tv-head th { font-size: 13px; }
.tv-gap { height: 10px; }
</style>
</head>
<body>
<table>
  <tr>
    <td class="vTitle"><!--Text--></td>
  </tr>
  <tr class="tv-head">
    <th><!--Text1--><br><!--Teama--> <!--IconHeim--> <!--Text2--> <!--IconGast--> <!--Teamb--></th>
  </tr>
  <tr>
    <td>
      <!--Tabelle-->
      <br>
      <!-- BEGIN Liga -->
      <table style="width:95%%;margin:0 auto">
        <tr>
          <td class="vTitle"><!--Liganame--></td>
        </tr>
        <tr>
          <td>
            <table>
              <!-- BEGIN Inhalt -->
              <tr class="Zeilenklasse">
                <td><!--Datum--></td>
                <td style="text-align:right"><!--Heim--></td>
                <td style="text-align:center">&nbsp;-&nbsp;</td>
                <td style="text-align:left"><!--Gast--></td>
                <td><!--Tore--></td>
                <td><!--Spielbericht--></td>
                <td><!--Notiz--></td>
              </tr>
              <!-- END Inhalt -->
            </table>
          </td>
        </tr>
      </table>
      <!-- END Liga -->
      <br>
      <!--Statistik-->
      <br>
      <!--Besonderheiten-->
    </td>
  </tr>
</table>
<table>
  <tr>
    <td style="width:40%%" class="vFooter"><!--Pdf--></td>
    <td style="width:60%%" class="vFooter"><!--VERSION--><br><!--VERSIONa--><br><!--SPRACHE--><br><!--Dauer--></td>
  </tr>
</table>
</body>
</html>
