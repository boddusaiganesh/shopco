<?php
/**
 * Template Part: New Arrivals
 *
 * Displays products from a selected WooCommerce category.
 * The business user can change the category via ACF.
 * Product data (title, price, image, rating) comes from WooCommerce.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('WooCommerce')) {
    return;
}

$section_title = get_field('new_arrivals_title') ?: 'NEW ARRIVALS';
$category_id   = get_field('new_arrivals_category');
$product_count = get_field('new_arrivals_count') ?: 4;
$button_text   = get_field('new_arrivals_button_text') ?: 'View All';
$button_link   = get_field('new_arrivals_button_link') ?: '#';

$args = array(
    'post_type'      => 'product',
    'posts_per_page' => intval($product_count),
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
);

if (!empty($category_id)) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => intval($category_id),
        ),
    );
}

$products = new WP_Query($args);

if (!$products->have_posts()) {
    wp_reset_postdata();
    return;
}
?>

<section class="new-arrivals" aria-labelledby="new-arrivals-title">
    
    <h2 class="new-arrivals__title" id="new-arrivals-title">
        <?php echo esc_html($section_title); ?>
    </h2>

    <div class="new-arrivals__grid">
        <?php while ($products->have_posts()) : $products->the_post(); ?>
            <?php
            global $product;
            
            $product_title    = get_the_title();
            $product_link     = get_permalink();
            $product_image    = wp_get_attachment_image_src(get_post_thumbnail_id(), 'medium');
            $regular_price    = $product->get_regular_price();
            $sale_price       = $product->get_sale_price();
            $current_price    = $product->get_price();
            $average_rating   = $product->get_average_rating();
            $rating_count     = $product->get_rating_count();
            
            $discount = 0;
            if ($sale_price && $regular_price) {
                $discount = shopco_get_discount_percentage(
                    floatval($regular_price),
                    floatval($sale_price)
                );
            }
            ?>

            <a href="<?php echo esc_url($product_link); ?>" class="product-card">
                
                <div class="product-card__image-wrapper">
                    <?php if (!empty($product_image)) : ?>
                        <img 
                            class="product-card__image" 
                            src="<?php echo esc_url($product_image[0]); ?>" 
                            alt="<?php echo esc_attr($product_title); ?>"
                            width="<?php echo esc_attr($product_image[1]); ?>"
                            height="<?php echo esc_attr($product_image[2]); ?>"
                            loading="lazy"
                        >
                    <?php else : ?>
                        <img 
                            class="product-card__image" 
                            src="<?php echo esc_url(wc_placeholder_img_src('medium')); ?>" 
                            alt="<?php echo esc_attr($product_title); ?>"
                            loading="lazy"
                        >
                    <?php endif; ?>
                </div>

                <h3 class="product-card__title">
                    <?php echo esc_html($product_title); ?>
                </h3>

                <div class="product-card__rating">
                    <?php
                    $display_rating = $average_rating ?: 0;
                    echo shopco_get_star_rating_html(floatval($display_rating));
                    ?>
                    <span class="product-card__rating-text">
                        <?php echo esc_html(number_format(floatval($display_rating), 1)); ?>/5
                    </span>
                </div>

                <div class="product-card__pricing">
                    <span class="product-card__price">
                        $<?php echo esc_html($current_price); ?>
                    </span>

                    <?php if ($sale_price && $regular_price && $regular_price !== $sale_price) : ?>
                        <span class="product-card__price--original">
                            $<?php echo esc_html($regular_price); ?>
                        </span>
                        
                        <?php if ($discount > 0) : ?>
                            <span class="product-card__discount-badge">
                                -<?php echo esc_html($discount); ?>%
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </a>

        <?php endwhile; ?>
    </div>

    <?php if (!empty($button_text)) : ?>
        <div class="new-arrivals__view-all">
            <a href="<?php echo esc_url($button_link); ?>" class="new-arrivals__view-all-btn">
                <?php echo esc_html($button_text); ?>
            </a>
        </div>
    <?php endif; ?>

</section>

<hr class="section-divider">

<?php
wp_reset_postdata();
