<?php 
if ( ! defined( 'WPINC' ) ) { die('Restricted Area!'); }
get_header(); ?>
<section class="posts">
    <div class="container-lg">
        <div class="row">
          <div class="col-md-8">
            <?php get_template_part( '_assets/template-parts/loop', 'search-results' ); ?>
            <div class="row">
              <div class="col">
                <?php 
                  if (function_exists("bootstrap_pagination")) {
                    bootstrap_pagination();
                  }
                ?> 
              </div>
            </div>
          </div>
          <div class="col-md-4 sidebar"> 
            <?php dynamic_sidebar('category-sidebar'); ?>
          </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>