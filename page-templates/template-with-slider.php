<?php /* Template Name: Template with slider */ ?>
<?php
get_template_part("parts/head");
?>

<body>
    <?php
    get_template_part("parts/header");
    ?>

    <main class="et-main">
        <?php
        slider();
        ?>
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                the_title('<h1 class="et-title">', '</h1>');
                the_content();
                echo get_post_meta(get_the_id(), "location", true);
            }
        } else
            echo '<p>No content found</p>';
        ?>
    </main>
    <?php
    get_template_part("parts/footer");
    ?>
</body>

</html>