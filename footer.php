<?php
	if ( ! defined( 'WPINC' ) ) { die('Restricted Area!'); } 

	$blogName = get_bloginfo('name');
	$blogDesc = get_bloginfo('description');
?>
		</main>
		<footer id="footer">
			<div class="container-xl">
				<div class="row">
					<div class="col text-center">&copy;<?php echo date('Y'); ?> <?php echo $blogName; ?> - <?php echo $blogDesc; ?></div>
				</div>
			</div>
		</footer>
		<a id="toTop" title="Go to top"><i class="fa fa-chevron-up" aria-hidden="true"></i></a>
		<?php wp_footer(); ?>
		<?php if (FONTAWESOME === true) : ?>
		<link async rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.3/css/all.css" integrity="sha384-SZXxX4whJ79/gErwcOYf+zWLeJdY/qpuqC4cAa9rOGUstPomtqpuNWT9wdPEn2fk" crossorigin="anonymous">
		<?php endif; ?>
		<noscript>
			<link rel="stylesheet" href="<?php echo get_bloginfo('template_url').'/_assets/css/bootstrap-min.css'; ?>">
            <div id="nojs">
                <div class="content">
                    <p class="h3">This site requires JavaScript to function properly.</p>
                    <p>Please enable JavaScript to continue.<br><strong>Learn how <a href="https://www.enable-javascript.com/" target="_blank" rel="nofollow">here</a>.</strong></p>
                </div>
            </div>
		</noscript>
	</body>
</html>