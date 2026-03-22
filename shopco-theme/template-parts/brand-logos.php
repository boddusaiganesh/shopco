<?php
/**
 * Template Part: Brand Logos
 *
 * Displays brand partner logos in a black strip.
 * Logos are dynamically managed via ACF repeater field.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

$brand_logos = get_field('brand_logos');

if (empty($brand_logos) || !is_array($brand_logos)) {
    return;
}
?>

<section class="brand-logos" aria-label="<?php esc_attr_e('Brand Partners', 'shopco'); ?>">
    <div class="brand-logos__grid">
        <?php foreach ($brand_logos as $brand) : ?>
            <?php if (!empty($brand['brand_logo'])) : ?>
                <div class="brand-logos__item">
                    <img 
                        src="<?php echo esc_url($brand['brand_logo']['url']); ?>" 
                        alt="<?php echo esc_attr($brand['brand_name'] ?: 'Brand logo'); ?>"
                        width="<?php echo esc_attr($brand['brand_logo']['width']); ?>"
                        height="<?php echo esc_attr($brand['brand_logo']['height']); ?>"
                        loading="lazy"
                    >
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
