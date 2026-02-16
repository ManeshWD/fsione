<?php
/**
 * Template Name: Front Page
 * 
 * The front page template file.
 */

get_header();
?>

<main class="site-main">

    <?php get_template_part('templates/hero'); ?>

    <?php get_template_part('templates/sections/section', 'product'); ?>

    <?php get_template_part('templates/sections/section', 'services'); ?>

    <?php get_template_part('templates/sections/section', 'design'); ?>

    <?php get_template_part('templates/sections/section', 'agentedge'); ?>

    <?php get_template_part('templates/sections/section', 'team'); ?>

    <?php get_template_part('templates/sections/section', 'news'); ?>

    <?php get_template_part('templates/sections/section', 'stories'); ?>

    <?php get_template_part('templates/sections/section', 'careers'); ?>

    <?php get_template_part('templates/sections/section', 'cta'); ?>

</main>

<?php
get_footer();
