<?php 
if ( ! defined( 'WPINC' ) ) { die('Restricted Area!'); }
get_header();
pageTopBanner();
pageBuilder(); ?>
<section class="posts">
    <div class="container-lg">
        <div class="row">
          <div class="col-12">
            <?php get_template_part( '_assets/template-parts/loop', 'cat' ); ?>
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
        </div>
    </div>
</section>
<?php get_footer(); ?>