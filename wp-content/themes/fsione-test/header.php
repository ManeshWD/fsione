<?php
/**
 * Header template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
	<div class="header-inner container">

		<!-- Logo -->
		<div class="site-logo">
			<?php
			if ( has_custom_logo() ) {
				$logo_id = get_theme_mod( 'custom_logo' );
				echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="logo-link">';
				echo wp_get_attachment_image(
					$logo_id,
					'full',
					false,
					array(
						'class' => 'custom-logo',
						'alt'   => get_bloginfo( 'name' ),
					)
				);
				echo '</a>';
			} else {
				echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . get_bloginfo( 'name' ) . '</a>';
			}
			?>
		</div>

		<!-- Desktop Navigation -->
		<nav class="desktop-navigation">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'desktop-menu',
					'fallback_cb'    => false,
					'walker'         => new Software_Company_Mega_Menu_Walker(),
				)
			);
			?>
		</nav>

		<!-- Header Actions -->
		<div class="header-actions">

			<!-- Search (No Background) -->
			<button class="header-search" aria-label="Search">
				<span></span>
			</button>

			<a href="#" class="btn-primary desktop-cta">Get Started</a>

			<!-- Hamburger (Mobile Only) -->
			<button class="header-menu-toggle" aria-label="Open Menu">
				<span></span>
				<span></span>
				<span></span>
			</button>

		</div>
	</div>
</header>

<!-- FULL SCREEN OVERLAY -->
<div class="menu-overlay">
	<div class="menu-overlay-inner container">

		<div class="menu-overlay-header">
			<div class="site-logo">
				<?php
				if ( has_custom_logo() ) {
					echo wp_get_attachment_image(
						get_theme_mod( 'custom_logo' ),
						'full',
						false,
						array(
							'class' => 'custom-logo',
							'alt'   => get_bloginfo( 'name' ),
						)
					);
				} else {
					echo get_bloginfo( 'name' );
				}
				?>
			</div>

			<button class="menu-close" aria-label="Close Menu">&times;</button>
		</div>

		<nav class="overlay-navigation">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'overlay-menu',
					'walker'         => new Software_Company_Mega_Menu_Walker(),
				)
			);
			?>
		</nav>

		<div class="overlay-cta">
			<a href="#" class="btn-primary">Get Started</a>
		</div>

	</div>
</div>

