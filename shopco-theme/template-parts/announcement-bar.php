<?php
/**
 * Template Part: Announcement Bar
 *
 * Displays the top announcement bar with dynamic content from ACF.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

$show_bar    = get_field('announcement_show');
$text        = get_field('announcement_text');
$link_text   = get_field('announcement_link_text');
$link_url    = get_field('announcement_link_url');

if (!$show_bar || empty($text)) {
    return;
}
?>

<div class="announcement-bar" id="announcement-bar" role="banner" aria-label="<?php esc_attr_e('Announcement', 'shopco'); ?>">
    <div class="announcement-bar__content">
        <span class="announcement-bar__text">
            <?php echo esc_html($text); ?>
        </span>

        <?php if (!empty($link_text) && !empty($link_url)) : ?>
            <a href="<?php echo esc_url($link_url); ?>" class="announcement-bar__link">
                <?php echo esc_html($link_text); ?>
            </a>
        <?php endif; ?>
    </div>

    <button 
        class="announcement-bar__close" 
        aria-label="<?php esc_attr_e('Close announcement', 'shopco'); ?>"
        onclick="document.getElementById('announcement-bar').classList.add('is-hidden')"
    >
        &times;
    </button>
</div>
