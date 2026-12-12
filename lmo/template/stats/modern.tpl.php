<!DOCTYPE html>
<html lang="<!--Lang-->" class="<!--Themeklasse-->">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><!--Teama--> - <!--Teamb--></title>
<style>
:root {
  --bg: #f3f5f9;
  --card: #fff;
  --fg: #1c2333;
  --muted: #6b7488;
  --line: #e4e8f0;
  --accent: #2f5bea;
  --a: #2f5bea;
  --u: #b6bdcc;
  --b: #e8590c;
  --win: #1c2333;
}
/* dark: automatic (system setting) unless forced to light, or forced dark (class set from the LMO dark mode setting) */
@media (prefers-color-scheme: dark) {
  :root:not(.lmo-theme-light) {
    --bg: #141824;
    --card: #1d2333;
    --fg: #e9ecf4;
    --muted: #98a1b6;
    --line: #2a3248;
    --accent: #7f9cff;
    --a: #6f8cff;
    --u: #56607a;
    --b: #ff8a4c;
    --win: #fff;
  }
}
:root.lmo-theme-dark {
  --bg: #141824;
  --card: #1d2333;
  --fg: #e9ecf4;
  --muted: #98a1b6;
  --line: #2a3248;
  --accent: #7f9cff;
  --a: #6f8cff;
  --u: #56607a;
  --b: #ff8a4c;
  --win: #fff;
}
* { box-sizing: border-box; }
body {
  margin: 0;
  padding: 12px;
  background: var(--bg);
  color: var(--fg);
  font: 14px/1.45 system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
}
.tv { max-width: 640px; margin: 0 auto; }
.tv-card:empty { display: none; }
.tv-card {
  margin: 0 0 12px;
  padding: 14px 16px;
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: 14px;
  box-shadow: 0 1px 2px rgba(20, 30, 60, .06);
}
.tv-kicker { margin: 0 0 6px; color: var(--muted); font-size: 11px; letter-spacing: .08em; text-transform: uppercase; text-align: center; }
.tv-teams { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 12px; }
.tv-team { display: flex; flex-direction: column; align-items: center; gap: 6px; font-weight: 700; font-size: 16px; text-align: center; }
.tv-team img { max-height: 56px; width: auto; }
.tv-vs { color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: .08em; }
.tv-none { margin: 12px 0 0; text-align: center; color: var(--muted); }
.tv-none:empty, .tv-empty .tv-bar, .tv-empty .tv-legend, .tv-empty .tv-goals { display: none; }
.tv-bar { display: flex; height: 12px; margin: 14px 0 6px; overflow: hidden; border-radius: 999px; background: var(--line); }
.tv-bar span { display: block; height: 100%; }
.tv-bar .a { background: var(--a); }
.tv-bar .u { background: var(--u); }
.tv-bar .b { background: var(--b); }
.tv-legend { display: flex; justify-content: space-between; font-size: 13px; }
.tv-legend b { font-size: 20px; display: block; line-height: 1.1; }
.tv-legend .mid { text-align: center; color: var(--muted); }
.tv-legend .end { text-align: right; }
.tv-goals { margin-top: 6px; color: var(--muted); font-size: 12px; text-align: center; }
.tv-league { margin: 0 0 8px; font-size: 12px; font-weight: 700; color: var(--accent); }
.tv-match { display: grid; grid-template-columns: 5.5em 1fr auto 1fr auto; align-items: center; gap: 8px; padding: 8px 0; border-top: 1px solid var(--line); }
.tv-match:first-of-type { border-top: 0; }
.tv-date { color: var(--muted); font-size: 12px; }
.tv-home { text-align: right; }
.tv-guest { text-align: left; }
.tv-home.win, .tv-guest.win { font-weight: 700; color: var(--win); }
.tv-score { min-width: 4.5em; padding: 3px 10px; border-radius: 8px; background: var(--bg); font-weight: 700; text-align: center; white-space: nowrap; }
.tv-icons { min-width: 2.5em; text-align: right; }
.tv-card table.tv-table { width: 100%; border-collapse: collapse; margin: 0; }
.tv-card .tv-table td { padding: 6px 4px; border-top: 1px solid var(--line); font-size: 13px; }
.tv-card .tv-table tr.vZeilenklasse td { border-top: 0; color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: .04em; }
.tv-card .tv-table td.vTitle { padding: 0 0 8px; border: 0; color: var(--accent); font-size: 12px; font-weight: 700; text-align: left !important; text-transform: none; letter-spacing: 0; }
a { color: var(--accent); text-decoration: none; }
a span.popup { display: none; }
a:hover span.popup {
  display: inline; position: absolute; width: 14em; margin: 1.6em 0 0 -4em; padding: .5em; z-index: 9;
  background: var(--card); color: var(--fg); border: 1px solid var(--line); border-radius: 8px; box-shadow: 0 4px 14px rgba(0, 0, 0, .18); white-space: normal; text-align: center;
}
img { vertical-align: middle; }
.tv-foot { display: flex; justify-content: space-between; gap: 12px; padding: 4px 6px; color: var(--muted); font-size: 10px; }
.tv-foot a { color: inherit; }
@media (max-width: 440px) {
  .tv-match { grid-template-columns: 1fr auto 1fr; }
  .tv-date, .tv-icons { grid-column: 1 / -1; text-align: left; }
}
</style>
</head>
<body>
<div class="tv">
  <div class="tv-card <!--KlasseLeer-->">
    <p class="tv-kicker"><!--Text--></p>
    <div class="tv-teams">
      <div class="tv-team"><!--IconHeimBig--><span><!--Teama--></span></div>
      <div class="tv-vs"><!--Text2--></div>
      <div class="tv-team"><!--IconGastBig--><span><!--Teamb--></span></div>
    </div>
    <div class="tv-bar" role="img" aria-label="<!--SiegeA--> : <!--Unentschieden--> : <!--SiegeB-->">
      <span class="a" style="width:<!--ProzentA-->%"></span><span class="u" style="width:<!--ProzentU-->%"></span><span class="b" style="width:<!--ProzentB-->%"></span>
    </div>
    <div class="tv-legend">
      <div><b><!--SiegeA--></b>S</div>
      <div class="mid"><b><!--Unentschieden--></b>U</div>
      <div class="end"><b><!--SiegeB--></b>S</div>
    </div>
    <div class="tv-goals"><!--ToreA--> : <!--ToreB--></div>
    <p class="tv-none"><!--KeineBegegnung--></p>
  </div>

  <div class="tv-card"><!--Besonderheiten--></div>

  <!-- BEGIN Liga -->
  <div class="tv-card">
    <p class="tv-league"><!--Liganame--></p>
    <!-- BEGIN Inhalt -->
    <div class="tv-match">
      <div class="tv-date"><!--Datum--></div>
      <div class="tv-home <!--KlasseHeim-->"><!--Heim--></div>
      <div class="tv-score"><!--Tore--></div>
      <div class="tv-guest <!--KlasseGast-->"><!--Gast--></div>
      <div class="tv-icons"><!--Spielbericht--> <!--Notiz--></div>
    </div>
    <!-- END Inhalt -->
  </div>
  <!-- END Liga -->

  <div class="tv-card"><!--Tabelle--></div>
  <div class="tv-card"><!--Spiela--></div>
  <div class="tv-card"><!--Spielb--></div>

  <div class="tv-foot">
    <div><!--Pdf--></div>
    <div style="text-align:right"><!--VERSION--> &middot; <!--Dauer--></div>
  </div>
</div>
</body>
</html>
