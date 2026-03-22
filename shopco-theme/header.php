<?php
/**
 * Theme Header
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#000000">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="site-wrapper">

    <?php
    get_template_part('template-parts/announcement-bar');
    ?>

    <header class="site-header" role="banner">
        <div class="site-header__inner">
            
            <div class="site-header__left">
                <button class="site-header__hamburger" aria-label="<?php esc_attr_e('Open menu', 'shopco'); ?>" aria-expanded="false">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 12H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 6H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="site-header__logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
                        <?php echo esc_html(get_bloginfo('name')); ?>
                    </a>
                </div>
            </div>

            <div class="site-header__actions">
                <button class="site-header__action-btn" aria-label="<?php esc_attr_e('Search', 'shopco'); ?>">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.0833 17.4167C14.1334 17.4167 17.4167 14.1334 17.4167 10.0833C17.4167 6.03325 14.1334 2.75 10.0833 2.75C6.03325 2.75 2.75 6.03325 2.75 10.0833C2.75 14.1334 6.03325 17.4167 10.0833 17.4167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M19.25 19.25L15.2625 15.2625" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#'); ?>" class="site-header__action-btn" aria-label="<?php esc_attr_e('Cart', 'shopco'); ?>">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.5 1.83333L2.75 5.5V18.3333C2.75 18.8196 2.94315 19.2859 3.28697 19.6297C3.63079 19.9735 4.09708 20.1667 4.58333 20.1667H17.4167C17.9029 20.1667 18.3692 19.9735 18.713 19.6297C19.0569 19.2859 19.25 18.8196 19.25 18.3333V5.5L16.5 1.83333H5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2.75 5.5H19.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.6667 9.16667C14.6667 10.1391 14.2804 11.0718 13.5927 11.7594C12.9051 12.4471 11.9725 12.8333 11 12.8333C10.0275 12.8333 9.09491 12.4471 8.40728 11.7594C7.71964 11.0718 7.33333 10.1391 7.33333 9.16667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>

                <a href="<?php echo esc_url(function_exists('wc_get_account_endpoint_url') ? wc_get_page_permalink('myaccount') : '#'); ?>" class="site-header__action-btn" aria-label="<?php esc_attr_e('Account', 'shopco'); ?>">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.3333 19.25V17.4167C18.3333 16.4442 17.9471 15.5116 17.2594 14.8239C16.5718 14.1363 15.6391 13.75 14.6667 13.75H7.33333C6.36087 13.75 5.42824 14.1363 4.74061 14.8239C4.05298 15.5116 3.66667 16.4442 3.66667 17.4167V19.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11 10.0833C13.0251 10.0833 14.6667 8.44171 14.6667 6.41667C14.6667 4.39162 13.0251 2.75 11 2.75C8.97496 2.75 7.33333 4.39162 7.33333 6.41667C7.33333 8.44171 8.97496 10.0833 11 10.0833Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

        </div>
    </header>
