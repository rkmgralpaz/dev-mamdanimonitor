<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<?php require 'constants.php'; ?>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php $page_title = wp_get_document_title(); ?>
    <meta name="title" content="<?php echo $page_title; ?>">
    <title><?php echo $page_title; ?></title>
    <?php wp_head(); ?>
    <link rel="stylesheet" href="https://use.typekit.net/bmf4pbo.css">
</head>

<?php $body_classes = implode(' ', get_body_class()); ?>

<body class="<?php echo $body_classes; ?> theme theme--1 theme--mode-light">

    <?php wp_body_open(); ?>

    <?php include get_template_directory() . '/partials/header/scripts.php' ?>

    <button id="skip-to-content-btn" class="skip-to-content-btn" aria-label="Skip to content">Skip to content</button>
    <button id="open-main-nav-btn" class="open-main-nav-btn" aria-label="Open Main Nav">Open Main Nav</button>

    <?php include get_template_directory() . '/partials/header/main-nav.php'; ?>

    <?php $body_classes_array = explode(' ', $body_classes); ?>

    <?php
    include get_template_directory() . '/partials/header/header.php';
    ?>

    <main id=" main-content" class="main-content">