<header class="et-header">
    <section class="et-header-nav">
        <a href="<?php echo get_home_url(); ?>" class="et-logo">
            <?php 
            the_custom_logo(); 
            // add default if costumor hasn't uploaded a logo
            ?>
        </a>
        <?php
        wp_nav_menu(["main-menu"]);
        ?>
        <?php
        echo get_search_form()
        ?>
        <!-- <form action="">
            <input type="text" name="s" id="" placeholder="Søg på siden">
            <input type="submit" value="Søg">
        </form> -->
    </section>
    <?php
    get_template_part("parts/slider/slider");
    ?>
</header>