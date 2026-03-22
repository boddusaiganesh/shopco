<?php
/**
 * Template Part: Hero Banner
 *
 * Displays hero section with heading, description, CTA button,
 * stats counters, and hero image — all from ACF fields.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

$heading     = get_field('hero_heading');
$subheading  = get_field('hero_subheading');
$button_text = get_field('hero_button_text');
$button_link = get_field('hero_button_link');
$hero_image  = get_field('hero_image');
$stats       = get_field('hero_stats');
?>

<section class="hero-banner" aria-label="<?php esc_attr_e('Hero Banner', 'shopco'); ?>">
    
    <div class="hero-banner__content">
        
        <?php if (!empty($heading)) : ?>
            <h1 class="hero-banner__heading">
                <?php echo esc_html($heading); ?>
            </h1>
        <?php endif; ?>

        <?php if (!empty($subheading)) : ?>
            <p class="hero-banner__description">
                <?php echo esc_html($subheading); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($button_text)) : ?>
            <a href="<?php echo esc_url($button_link ?: '#'); ?>" class="hero-banner__cta">
                <?php echo esc_html($button_text); ?>
            </a>
        <?php endif; ?>

        <?php if (!empty($stats) && is_array($stats)) : ?>
            <div class="hero-banner__stats">
                <?php foreach ($stats as $stat) : ?>
                    <div class="hero-banner__stat">
                        <span class="hero-banner__stat-number">
                            <?php echo esc_html($stat['stat_number']); ?>
                        </span>
                        <span class="hero-banner__stat-label">
                            <?php echo esc_html($stat['stat_label']); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

    <?php if (!empty($hero_image)) : ?>
        <div class="hero-banner__image-wrapper">
            <svg class="hero-banner__decoration hero-banner__star--large" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M28 0L31.9 24.1L56 28L31.9 31.9L28 56L24.1 31.9L0 28L24.1 24.1L28 0Z" fill="#000"/>
            </svg>
            
            <svg class="hero-banner__decoration hero-banner__star--small" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 0L25.07 18.93L44 22L25.07 25.07L22 44L18.93 25.07L0 22L18.93 18.93L22 0Z" fill="#000"/>
            </svg>

            <img 
                class="hero-banner__image" 
                src="<?php echo esc_url($hero_image['url']); ?>" 
                alt="<?php echo esc_attr($hero_image['alt'] ?: $heading); ?>"
                width="<?php echo esc_attr($hero_image['width']); ?>"
                height="<?php echo esc_attr($hero_image['height']); ?>"
                loading="eager"
            >
        </div>
    <?php endif; ?>

</section>
