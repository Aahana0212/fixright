<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); // Plugins and WordPress add their CSS and scripts here. ?>
</head>
<body <?php body_class( 'flex min-h-screen flex-col bg-white text-ink antialiased' ); ?>>
<?php wp_body_open(); ?>
<header class="border-b-4 border-brick">
	<div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-8 gap-y-3 px-5 py-4">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-2xl font-extrabold tracking-tight text-navy">FixRight</a>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'main',
				'container'      => 'nav',
				'menu_class'     => 'main-menu',
				'fallback_cb'    => false,
			)
		);
		?>
	</div>
</header>
<main class="flex-1">
