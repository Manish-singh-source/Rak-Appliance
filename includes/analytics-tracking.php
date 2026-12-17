<?php
// GA4 Frontend Tracking snippet.
// Included in public page <head> sections.
// Silently skipped if config/analytics.php is missing or measurement_id is not set.

$_ga4CfgFile = __DIR__ . '/../config/analytics.php';
$_ga4Id      = '';

if (file_exists($_ga4CfgFile)) {
    $_ga4Config = require $_ga4CfgFile;
    $_ga4Id     = $_ga4Config['measurement_id'] ?? '';
}

if ($_ga4Id && $_ga4Id !== 'G-XXXXXXXXXX'):
?>
<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($_ga4Id, ENT_QUOTES, 'UTF-8') ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= htmlspecialchars($_ga4Id, ENT_QUOTES, 'UTF-8') ?>', {
    page_path: window.location.pathname + window.location.search
  });
</script>
<?php
endif;
unset($_ga4CfgFile, $_ga4Config, $_ga4Id);
?>
