<?php
/**
 * Shared <head> for public pages.
 * Set $pageTitle and (optionally) $pageDescription / $assetBase before including.
 */
$pageTitle = $pageTitle ?? 'Associa8';
$pageDescription = $pageDescription ?? 'Associa8 is a multi-tenant platform for fraternities, sororities, societies and associations: membership, chapters, admissions, dues, events and records in one secure workspace.';
$assetBase = $assetBase ?? '';
?>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>" />
<meta name="theme-color" content="#0b1530" />
<meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>" />
<meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..600;1,9..144,400..600&family=Manrope:wght@400..800&display=swap" rel="stylesheet" />
<link rel="icon" href="<?php echo $assetBase; ?>images/fav-logo.png" type="image/png" />
<link rel="stylesheet" href="<?php echo $assetBase; ?>css/site.css?v=20261130-1" />
<script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
<script>document.documentElement.classList.remove('no-js');</script>
