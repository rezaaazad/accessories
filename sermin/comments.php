<?php
if (!defined('ABSPATH') || post_password_required()) return;
if (have_comments()) {
    echo '<ol>';
    wp_list_comments();
    echo '</ol>';
    the_comments_pagination();
}
comment_form();
