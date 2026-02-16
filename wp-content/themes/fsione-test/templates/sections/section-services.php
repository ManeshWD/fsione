<?php
/**
 * Services Section Template
 * Displays services cards with icons, titles, descriptions, and buttons
 */

// Get ACF fields for Services section
$services_small_heading = get_field('services_small_heading');
$services_big_heading = get_field('services_big_heading');
$services_description = get_field('services_description');

// Only display section if we have content
if (have_rows('service') || $services_big_heading):
?>

<section class="services-section">
	<div class="container">
		
		<?php if ($services_small_heading || $services_big_heading || $services_description): ?>
		<div class="services-header">
			<?php if ($services_small_heading): ?>
			<h2 class="services-heading"><?php echo esc_html($services_small_heading); ?></h2>
			<?php endif; ?>
			
			<?php if ($services_big_heading): ?>
			<p class="services-description"><?php echo esc_html($services_big_heading); ?></p>
			<?php endif; ?>
			
			<?php if ($services_description): ?>
			<p class="services-subdescription"><?php echo esc_html($services_description); ?></p>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<?php if (have_rows('service')): ?>
		<div class="services-grid">
			
			<?php while (have_rows('service')): the_row(); 
				$icon = get_sub_field('service_icon');
				$title = get_sub_field('service_heading_') ?: get_sub_field('service_heading') ?: get_sub_field('service_title') ?: get_sub_field('title') ?: get_sub_field('heading');
				$description = get_sub_field('service_description');
				$button_text = get_sub_field('service_button_text');
				$button_link = get_sub_field('service_button_link');
			?>
			
			<div class="service-card">
				
				<?php if ($icon): ?>
				<div class="service-icon">
					<img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt'] ?: $title); ?>">
				</div>
				<?php endif; ?>
				
				<?php if ($title): ?>
				<h3 class="service-title"><?php echo esc_html($title); ?></h3>
				<?php endif; ?>
				
				<?php if ($description): ?>
				<p class="service-desc"><?php echo esc_html($description); ?></p>
				<?php endif; ?>
				
				<?php if ($button_text && $button_link): 
					$url = is_array($button_link) ? $button_link['url'] : $button_link;
				?>
				<a href="<?php echo esc_url($url); ?>" class="service-btn">
					<?php echo esc_html($button_text); ?>
					<span class="btn-arrow">→</span>
				</a>
				<?php endif; ?>
				
			</div>
			
			<?php endwhile; ?>
			
		</div>
		<?php endif; ?>

	</div>
</section>

<?php endif; ?>
