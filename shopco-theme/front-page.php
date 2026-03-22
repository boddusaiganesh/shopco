<?php
/**
 * Front Page Template
 * 
 * This is the main homepage template that assembles all sections.
 * Each section pulls dynamic content from ACF fields.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main" role="main">

    <?php
    get_template_part('template-parts/hero-banner');

    get_template_part('template-parts/brand-logos');

    get_template_part('template-parts/new-arrivals');
    ?>

</main>

<?php
get_footer();
