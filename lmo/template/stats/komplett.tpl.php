<!DOCTYPE html>
<html lang="<!--Lang-->" class="<!--Themeklasse-->">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><!--Teama--> vs. <!--Teamb--></title>
<script>
(function(){var h=document.documentElement,c=h.classList;
var dark=c.contains("lmo-theme-dark")||(!c.contains("lmo-theme-light")&&window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches);
h.setAttribute("data-bs-theme",dark?"dark":"light");})();
</script>
<link rel="stylesheet" href="<!--LmoUrl-->/help/assets/vendor/bootstrap/bootstrap.min.css">
<style>
.tv-table { width: 95%; margin: 0 auto 1rem; border-collapse: collapse; }
.tv-table td { padding: 3px 6px; }
.vTitle { font-weight: bold; color: #fff; background: #0d6efd; text-align: center; }
.vZeilenklasse { background: var(--bs-tertiary-bg, #f8f9fa); }
.Zeilenklasse { background: var(--bs-secondary-bg, #e9ecef); }
.vFooter { font-size: 10px; }
a span.popup { display: none; }
a:hover span.popup { display: inline; position: absolute; width: 14em; padding: .4em; background: var(--bs-body-bg, #fff); border: 1px solid #0d6efd; z-index: 999; white-space: normal; }
</style>
</head>
<body>
<div class="container">
  <div class="title">
    <h4><!--Text--></h4>
  </div>
</div>
<div class="container">
  <div class="row">
    <div class="col-3 text-end"><!--Teama--></div>
    <div class="col-2 text-center"><!--IconHeimBig--></div>
    <div class="col-1 text-center"><!--Text2--></div>
    <div class="col-2 text-center"><!--IconGastBig--></div>
    <div class="col-3 text-start"><!--Teamb--></div>
  </div>
  <!-- BEGIN Liga -->
  <div class="row mb-2 mt-5">
    <div class="col text-center text-light bg-primary shadow"><strong><!--Liganame--></strong></div>
  </div>
  <!-- BEGIN Inhalt -->
  <div class="row mb-3">
    <div class="col-2 text-start"><!--Datum--> <!--Uhr--></div>
    <div class="col-3 text-end d-none d-lg-block"><!--Heim--></div>
    <div class="col-2 text-end d-lg-none"><!--HeimMittel--></div>
    <div class="col-1 text-center"> - </div>
    <div class="col-3 text-start d-none d-lg-block"><!--Gast--></div>
    <div class="col-2 text-start d-lg-none"><!--GastMittel--></div>
    <div class="col-2 text-center"><!--Tore--> <!--SpielEnde--></div>
    <div class="col-1"><!--Notiz--></div>
  </div>
  <!-- END Inhalt -->
  <!-- END Liga -->
</div>
<!--Statistik-->
<br/>
<!--Besonderheiten-->
<br/>
<!--Spiela-->
<br/>
<!--Spielb-->
<br/>
<!--Tabelle-->
<br/>
<div class="container">
  <div class="row mt-5">
    <div class="col-4"><!--Pdf--></div>
    <div class="col-8 text-end"><!--VERSION--><br><!--VERSIONa--><br><!--SPRACHE--><br><!--Dauer--></div>
  </div>
</div>
<script src="<!--LmoUrl-->/help/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script>
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
    new bootstrap.Tooltip(element);
  });
</script>
</body>
</html>