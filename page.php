<?php
if ( ! defined( 'WPINC' ) ) { die('Restricted Area!'); }
get_header(); ?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <?php if ( have_rows( 'banner_modules' ) ) {
            pageTopBanner();
        } else {
            // do nothing
            echo '<!-- No Page Banner Module Content Available -->';
        }
        if ( have_rows( 'page_modules' ) ) {
            pageBuilder();
        } else {
            // do nothing
            echo '<!-- No Page Builder Module Content Available -->';
        } ?>
    <?php endwhile; ?>
<?php else : ?>
    <?php get_template_part( 'content', '404' ); ?>
<?php endif; ?>
<?php get_footer();
?>