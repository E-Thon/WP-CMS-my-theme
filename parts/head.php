<!DOCTYPE html>
<html lang="<?php echo get_locale(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo get_bloginfo(); ?></title>
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>?time=<?php echo time(); ?>">
    <?php
    wp_head();
    ?>
</head>
