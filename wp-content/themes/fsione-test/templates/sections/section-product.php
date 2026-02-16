<?php
/**
 * Product Section Template
 * Displays product/service information with split-screen layout
 */

$frontpage_id = get_option('page_on_front');

// Try common ACF field group names
$image = get_field('product_image', $frontpage_id) ?: get_field('image', $frontpage_id);
$small_heading = get_field('product_small_heading', $frontpage_id) ?: get_field('small_heading', $frontpage_id);
$big_heading = get_field('product_big_heading', $frontpage_id) ?: get_field('big_heading', $frontpage_id) ?: get_field('main_heading', $frontpage_id);
$description = get_field('product_description', $frontpage_id) ?: get_field('description', $frontpage_id);
$button_text = get_field('product_button', $frontpage_id) ?: get_field('button', $frontpage_id) ?: get_field('button_text', $frontpage_id);
$button_link = get_field('product_button_link', $frontpage_id) ?: get_field('button_link', $frontpage_id);

// Only display section if we have content
if ($image || $big_heading):
?>

<section class="product-section">
	<div class="container">
		<div class="product-grid">
			
			<?php if ($image): ?>
			<div class="product-image">
				<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?: $big_heading); ?>">
			</div>
			<?php endif; ?>

			<div class="product-content">
				
				<?php if ($small_heading): ?>
				<span class="product-label"><?php echo esc_html($small_heading); ?></span>
				<?php endif; ?>

				<?php if ($big_heading): ?>
				<h2 class="product-title"><?php echo esc_html($big_heading); ?></h2>
				<?php endif; ?>

				<?php if ($description): ?>
				<p class="product-description"><?php echo esc_html($description); ?></p>
				<?php endif; ?>

				<?php if ($button_text && $button_link): 
					$url = is_array($button_link) ? $button_link['url'] : $button_link;
				?>
				<a href="<?php echo esc_url($url); ?>" class="product-btn">
					<?php echo esc_html($button_text); ?>
				</a>
				<?php endif; ?>

			</div>

		</div>
	</div>
</section>

<?php endif; ?>
