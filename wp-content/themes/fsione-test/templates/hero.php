<?php
/**
 * Hero Slider Template
 * Uses Swiper.js for the slider functionality.
 */

// Check for slides from Option Page or current page
if( have_rows('slides','option') || have_rows('slides') ):
?>
  <section class="hero-slider" aria-label="Homepage hero slider">
    <div class="swiper hero-swiper">
      <div class="swiper-wrapper">
        <?php
        while( have_rows('slides','option') ? have_rows('slides','option') && the_row() : have_rows('slides') && the_row() ):
          $bg = get_sub_field('slide_background_image');
          $mob = get_sub_field('slide_mobile_image');
          $heading = get_sub_field('slide_heading');
          $sub = get_sub_field('slide_subheading');
          $cta_text = get_sub_field('slide_cta_text');
          $cta_url = get_sub_field('slide_cta_url');
          $overlay_color = get_sub_field('slide_overlay_color') ?: '#0f1724'; // Fallback
          // Strict check for empty string to allow 0 opacity
          $overlay_opacity_field = get_sub_field('slide_overlay_opacity');
          $overlay_opacity = ($overlay_opacity_field !== '') ? $overlay_opacity_field : 0.48;
          $alignment = get_sub_field('slide_alignment') ?: 'center';
          $parallax = get_sub_field('slide_parallax_strength') ?: 12;
          
          $bg_url = $bg ? esc_url($bg['url']) : '';
          $mob_url = $mob ? esc_url($mob['url']) : $bg_url;
        ?>
          <div class="swiper-slide" role="group" aria-label="slide">
            <div class="slide-bg" data-parallax="<?php echo esc_attr($parallax); ?>"
                 style="background-image: url('<?php echo $bg_url; ?>');"
                 data-mobile-src="<?php echo $mob_url; ?>"
            ></div>
            
            <div class="slide-overlay" style="background: <?php echo esc_attr($overlay_color); ?>; opacity: <?php echo esc_attr($overlay_opacity); ?>;"></div>
            
            <div class="slide-content slide-align-<?php echo esc_attr($alignment); ?>">
              <?php if($heading): ?>
                <h1 class="slide-heading" data-animate="stagger-up"><?php echo wp_kses_post($heading); ?></h1>
              <?php endif; ?>
              
              <?php if($sub): ?>
                <p class="slide-sub" data-animate="stagger-up" data-delay="120"><?php echo esc_html($sub); ?></p>
              <?php endif; ?>
              
              <?php if($cta_text && $cta_url): ?>
                <a class="slide-cta" href="<?php echo esc_url($cta_url); ?>" data-animate="stagger-up" data-delay="220">
                  <?php echo esc_html($cta_text); ?>
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endwhile; ?>
      </div><!-- .swiper-wrapper -->

      <div class="hero-controls">
        <div class="swiper-pagination"></div>
        <button class="swiper-button-prev" aria-label="Previous slide"></button>
        <button class="swiper-button-next" aria-label="Next slide"></button>
      </div>

    </div><!-- .swiper -->
  </section>
<?php endif; ?>
