<main class="et-main">

    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
            echo '<article class="et-post-container">';
            the_title('<h1 class="et-title-h1">', '</h1>');
            echo '<div class="et-post-content">';
            the_content();
            echo get_post_meta(get_the_id(), "location", true);
            echo '</div>';
            echo '</article>';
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
    <?php
    get_template_part("parts/comments/comments");
    ?>
</main>