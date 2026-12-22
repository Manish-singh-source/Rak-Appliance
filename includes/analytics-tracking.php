<?php
// Google tag (GA4 via tag ID GTM-M2DBJN9T, from GA4 → Data streams → rakappliances.com
// → "View tag instructions" → Install manually). Included in public page <head> sections.
// The tag ID is public, so it lives here and does not depend on the git-ignored config file.
// Skipped on localhost so local testing does not count as website traffic.

$_gtagHost  = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
$_gtagLocal = in_array($_gtagHost, ['localhost', '127.0.0.1', '::1', ''], true);

if (!$_gtagLocal):
?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M2DBJN9T');</script>
<!-- End Google Tag Manager -->
<?php
endif;
unset($_gtagHost, $_gtagLocal);
?>
