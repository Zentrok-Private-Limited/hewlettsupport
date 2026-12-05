<?php
/**
 * Shared HTML <head> metadata and stylesheet inclusions
 */
$pageTitle = isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Select Your Printer Model';
$pageDescription = isset($pageDescription) ? htmlspecialchars($pageDescription) : 'Download free printer drivers and get help with printer setup, offline issues, wireless connection, paper jams, and scanner problems. Expert support for HP, Epson, Brother, and Canon printers.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= $pageDescription ?>">
  <meta property="og:title" content="<?= $pageTitle ?>">
  <meta property="og:description" content="<?= $pageDescription ?>">
  <meta property="og:type" content="website">
  <link rel="icon" href="/favicon.ico" type="image/x-icon">

  <!-- Inter Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            heading: ['Inter', 'sans-serif'],
            subheading: ['Inter', 'sans-serif'],
          },
          colors: {
            primary: '#1955B4',
          }
        }
      }
    };
  </script>

  <!-- Custom Site Styles -->
  <link rel="stylesheet" href="/css/style.css">
  <?php if (!empty($extraStyles) && is_array($extraStyles)): ?>
    <?php foreach ($extraStyles as $styleHref): ?>
      <link rel="stylesheet" href="<?= htmlspecialchars($styleHref) ?>">
    <?php endforeach; ?>
  <?php endif; ?>

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- JivoChat Support Widget -->
  <script src="//code.jivosite.com/widget/yDtvXuck1d" async></script>
</head>
<body class="bg-background text-foreground antialiased font-sans">
