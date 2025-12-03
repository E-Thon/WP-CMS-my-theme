<?php
if (is_front_page()) {
    if (get_theme_mod("mytheme_enable_slider") == "1") {
        slider();
    }
}
?>