<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez les merveilles touristiques du Burundi - Lac Tanganyika, Source du Nil, Parcs Nationaux">
    <title><?php echo isset($page_title) ? escape_html($page_title) . ' - ' : ''; ?>Site Touristique du Burundi</title>
    
    <?php
    // Déterminer le chemin relatif vers la racine
    $depth = isset($page_depth) ? $page_depth : 0;
    $base_path = str_repeat('../', $depth);
    ?>
    
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/responsive.css">
</head>
<body>
    <?php include INCLUDES_PATH . '/nav.php'; ?>
    <main class="container">
