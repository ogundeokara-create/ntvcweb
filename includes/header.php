<?php
// Dynamic Header - includes/header.php

// Function to calculate correct relative path
function assetPath($file) {
    // Get the current script directory
    $depth = substr_count(dirname($_SERVER['SCRIPT_NAME']), '/');
    $prefix = str_repeat('../', max(0, $depth - 1)); // Adjust depending on depth
    return $prefix . $file;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>N.T.V.C. College</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
  <!-- CSS -->
  <link rel="stylesheet" href="<?php echo assetPath('assets/css/styles.css'); ?>">
</head>
<body>

<div class="boxed-container">

  <!-- Header -->
  <header>
    <div class="logo-container">
      <img src="<?php echo assetPath('assets/images/ntvc-logo.png'); ?>" alt="N.T.V.C. Logo" class="logo">
      <h2>NYAKACH TECHNICAL AND VOCATIONAL COLLEGE</h2>
    </div>
    <nav>
      <a href="<?php echo assetPath('index.php'); ?>">Home</a>
      <a href="<?php echo assetPath('pages/about.php'); ?>">About</a>
      <a href="<?php echo assetPath('pages/admissions.php'); ?>">Admissions</a>
      <a href="<?php echo assetPath('pages/academics.php'); ?>">Academics</a>
      <a href="<?php echo assetPath('pages/downloads.php'); ?>">Downloads</a>
      <a href="<?php echo assetPath('pages/contact.php'); ?>">Contact</a>
    </nav>
  </header>