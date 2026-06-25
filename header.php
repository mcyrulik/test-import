<?php
if ( ! defined( 'WPINC' ) ) { die('Restricted Area!'); }
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />
        <?php wp_head(); ?>
	</head>
	<body <?php body_class(); ?>>
		<?php 
			// Display any code required after opening body tag...
			$afterBody = get_field ('vsh_add_to_body', 'option');
			if ($afterBody): 
				echo $afterBody;
			endif;
			// Display H1 company name on homepage
			if ( is_front_page() ) :
				$blogName = get_bloginfo('name');
				$blogDesc = get_bloginfo('description');
				echo '<h1 class="visually-hidden-focusable">'.$blogName.'</h1>
				      <h2 class="visually-hidden-focusable">'.$blogDesc.'</h2>';
			endif;
		?>
		<a class="visually-hidden-focusable" href="#main">Skip to main content</a>
		<header id="header" class="fixed-top" role="navigation">
            <?php echo alertBar(); ?>
			<nav class="container navbar navbar-light navbar-expand-xl">
                <?php if (VSH_COMPANY_LOGO) { ?>
				    <a class="navbar-brand img" href="<?php echo home_url(); ?>"><img class="logo" alt="<?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>" src="<?php echo VSH_COMPANY_LOGO; ?>"><span><?php bloginfo('name'); ?> - <?php bloginfo('description'); ?></span></a>
                <?php } else { ?>
                    <a class="navbar-brand text" href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?><br><span class="desc"> <?php bloginfo('description'); ?></span></a>
                <?php } ?>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
					<div class="animated-icon1"><span></span><span></span><span></span></div>
				</button>

				<div class="collapse navbar-collapse" id="main-menu">
				<?php
					wp_nav_menu( array(
						'theme_location' => 'main-menu',
						'container' => false,
						'menu_class' => '',
						'fallback_cb' => '__return_false',
						'items_wrap' => '<ul id="%1$s" class="navbar-nav ms-xl-auto me-right mb-2 mb-lg-0 %2$s">%3$s</ul>',
						'depth' => 2,
						'walker' => new bootstrap_5_wp_nav_menu_walker()
					) );
				?>
				</div>
			</nav>
		</header>
		<main id="main" role="main">