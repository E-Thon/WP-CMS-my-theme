<?php
get_template_part("parts/head");
?>

<body>
    <?php
    get_template_part("parts/header/header");
    ?>
    <main class="et-main">
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                ?>
                <a href="<?php echo get_the_permalink(); ?>">
                    <?php
                    the_title('<h2 class="et-title-h2">', '</h2>');
                    echo '<div class="et-post-thumbnail">';
                    the_post_thumbnail("thumbnail");
                    the_excerpt();
                    echo '</div>';
                    ?>
                </a>
                <?php
            }
            ?>

            <div class="et-post-arrows">
                <div class="nav-previous">
                    <?php previous_posts_link('Tilbage'); ?>
                </div>
                <div class="nav-next">
                    <?php next_posts_link('Næste'); ?>
                </div>
            </div>

            <?php
        } else
            echo '<p>No content found</p>';
        ?>
    </main>
    <?php
    get_template_part("parts/footer/footer");
    ?>
</body>

</html>