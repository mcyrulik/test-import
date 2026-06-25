<?php
if ( ! defined( 'WPINC' ) ) { die('Restricted Area!'); }
get_header(); ?>
<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>
<section class="post">
    <div class="container-lg">
        <div class="row">
            <div class="col-md-8">
                <article class="article">

                <?php if ( has_post_thumbnail()) : ?>
                <div class="article-thumb">
                    <?php the_post_thumbnail('full', array('alt' => get_the_title(), 'class' => 'img-fluid')); ?>
                    <?php
                        $fCaption = get_the_post_thumbnail_caption();
                        if ($fCaption) : 
                            echo '<div class="caption">'.$fCaption.'</div>';
                        endif;
                    ?>
                </div>
                <?php endif; ?>

                <div class="article-info">
                    <strong><?php echo get_the_date(); ?></strong> | 
                    <?php if ( in_array( 'category', get_object_taxonomies( get_post_type() ) ) ) : ?>
                        <span class="cat-links"><?php echo get_the_category_list( _x( ', ', 'Used between list items, there is a space after the comma.', 'tnwcustom' ) ); ?></span>
                    <?php endif; ?>
                </div>

                <h1><?php the_title(); ?></h1>

                <?php the_content(); ?>

                </article>

                <?php
                    $tags = wp_get_post_tags($post->ID); //this is the adjustment, all the rest is bhlarsen
                    $htmltags = '<div class="article-tags"><span>Tags:</span> ';
                    foreach ( $tags as $tag ) {
                        $tag_link = get_tag_link( $tag->term_id );
                        
                        $htmltags .= "<a href='{$tag_link}' title='{$tag->name} Tag' class='{$tag->slug}'>";
                        $htmltags .= "{$tag->name}</a>, ";
                        
                    }
                    $htmltags = rtrim($htmltags, ", ");
                    $htmltags .= '</div>';
                    echo $htmltags;
                ?>

                <?php
                    // If comments are open or we have at least one comment, load up the comment template.
                    if ( comments_open() || get_comments_number() ) :
                        echo '<div class="row comments-area">';
                        comments_template();
                        echo '</div>';
                    endif;
                ?>

            </div>

            <aside class="col-md-4 sidebar">
                <?php dynamic_sidebar('posts-sidebar'); ?>
            </aside>

        </div>
    </div>
</section>
<?php endwhile; ?>
<?php else : ?>
<?php get_template_part( 'content', '404' ); ?>
<?php endif; ?>
<?php get_footer(); ?>