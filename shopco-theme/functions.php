<?php
/**
 * ShopCO Theme Functions
 *
 * @package ShopCO
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SHOPCO_VERSION', '1.0.0');
define('SHOPCO_DIR', get_template_directory());
define('SHOPCO_URI', get_template_directory_uri());

function shopco_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    add_theme_support('custom-logo', array(
        'height'      => 50,
        'width'       => 150,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'shopco'),
        'mobile'  => __('Mobile Menu', 'shopco'),
    ));
}
add_action('after_setup_theme', 'shopco_theme_setup');

function shopco_enqueue_assets() {
    wp_enqueue_style(
        'shopco-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'shopco-style',
        get_stylesheet_uri(),
        array('shopco-google-fonts'),
        SHOPCO_VERSION
    );

    wp_enqueue_script(
        'shopco-main',
        SHOPCO_URI . '/assets/js/main.js',
        array(),
        SHOPCO_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'shopco_enqueue_assets');

function shopco_register_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_announcement_bar',
        'title' => 'Homepage — Announcement Bar',
        'fields' => array(
            array(
                'key' => 'field_announcement_show',
                'label' => 'Show Announcement Bar',
                'name' => 'announcement_show',
                'type' => 'true_false',
                'default_value' => 1,
                'ui' => 1,
                'instructions' => 'Toggle the announcement bar on or off.',
            ),
            array(
                'key' => 'field_announcement_text',
                'label' => 'Announcement Text',
                'name' => 'announcement_text',
                'type' => 'text',
                'default_value' => 'Sign up and get 20% off to your first order.',
                'placeholder' => 'Enter announcement message',
                'instructions' => 'The main announcement message displayed in the bar.',
            ),
            array(
                'key' => 'field_announcement_link_text',
                'label' => 'Link Text',
                'name' => 'announcement_link_text',
                'type' => 'text',
                'default_value' => 'Sign Up Now',
                'placeholder' => 'e.g., Sign Up Now',
                'instructions' => 'The clickable link text at the end of the announcement.',
            ),
            array(
                'key' => 'field_announcement_link_url',
                'label' => 'Link URL',
                'name' => 'announcement_link_url',
                'type' => 'url',
                'default_value' => '#',
                'placeholder' => 'https://example.com/signup',
                'instructions' => 'Where should the link navigate to?',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 0,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_hero_banner',
        'title' => 'Homepage — Hero Banner',
        'fields' => array(
            array(
                'key' => 'field_hero_heading',
                'label' => 'Hero Heading',
                'name' => 'hero_heading',
                'type' => 'text',
                'default_value' => 'FIND CLOTHES THAT MATCHES YOUR STYLE',
                'instructions' => 'The main headline in the hero section.',
            ),
            array(
                'key' => 'field_hero_subheading',
                'label' => 'Hero Description',
                'name' => 'hero_subheading',
                'type' => 'textarea',
                'default_value' => 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.',
                'rows' => 3,
                'instructions' => 'The paragraph text below the heading.',
            ),
            array(
                'key' => 'field_hero_button_text',
                'label' => 'Button Text',
                'name' => 'hero_button_text',
                'type' => 'text',
                'default_value' => 'Shop Now',
                'instructions' => 'Text displayed on the CTA button.',
            ),
            array(
                'key' => 'field_hero_button_link',
                'label' => 'Button Link',
                'name' => 'hero_button_link',
                'type' => 'url',
                'default_value' => '#',
                'instructions' => 'URL the button links to.',
            ),
            array(
                'key' => 'field_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'instructions' => 'Upload the hero banner image. Recommended size: 600x600px or larger.',
            ),
            array(
                'key' => 'field_hero_stats',
                'label' => 'Statistics Counters',
                'name' => 'hero_stats',
                'type' => 'repeater',
                'layout' => 'table',
                'min' => 1,
                'max' => 4,
                'button_label' => 'Add Stat',
                'instructions' => 'Add statistics to display (e.g., "200+" and "International Brands").',
                'sub_fields' => array(
                    array(
                        'key' => 'field_stat_number',
                        'label' => 'Number',
                        'name' => 'stat_number',
                        'type' => 'text',
                        'placeholder' => 'e.g., 200+',
                    ),
                    array(
                        'key' => 'field_stat_label',
                        'label' => 'Label',
                        'name' => 'stat_label',
                        'type' => 'text',
                        'placeholder' => 'e.g., International Brands',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 1,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_brand_logos',
        'title' => 'Homepage — Brand Logos',
        'fields' => array(
            array(
                'key' => 'field_brand_logos',
                'label' => 'Brand Logos',
                'name' => 'brand_logos',
                'type' => 'repeater',
                'layout' => 'block',
                'min' => 1,
                'max' => 10,
                'button_label' => 'Add Brand Logo',
                'instructions' => 'Add brand logos to display in the black strip. Upload white or transparent PNG logos.',
                'sub_fields' => array(
                    array(
                        'key' => 'field_brand_logo_image',
                        'label' => 'Brand Logo',
                        'name' => 'brand_logo',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                        'library' => 'all',
                        'instructions' => 'Upload brand logo (white/transparent PNG recommended).',
                    ),
                    array(
                        'key' => 'field_brand_name',
                        'label' => 'Brand Name',
                        'name' => 'brand_name',
                        'type' => 'text',
                        'placeholder' => 'e.g., Gucci',
                        'instructions' => 'Used for accessibility (alt text).',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 2,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_new_arrivals',
        'title' => 'Homepage — New Arrivals Section',
        'fields' => array(
            array(
                'key' => 'field_new_arrivals_title',
                'label' => 'Section Title',
                'name' => 'new_arrivals_title',
                'type' => 'text',
                'default_value' => 'NEW ARRIVALS',
                'instructions' => 'The heading for this section.',
            ),
            array(
                'key' => 'field_new_arrivals_category',
                'label' => 'Product Category',
                'name' => 'new_arrivals_category',
                'type' => 'taxonomy',
                'taxonomy' => 'product_cat',
                'field_type' => 'select',
                'allow_null' => 1,
                'return_format' => 'id',
                'instructions' => 'Select which WooCommerce product category to show under New Arrivals. Leave empty to show latest products from all categories.',
            ),
            array(
                'key' => 'field_new_arrivals_count',
                'label' => 'Number of Products',
                'name' => 'new_arrivals_count',
                'type' => 'number',
                'default_value' => 4,
                'min' => 1,
                'max' => 12,
                'instructions' => 'How many products to display.',
            ),
            array(
                'key' => 'field_new_arrivals_button_text',
                'label' => 'Button Text',
                'name' => 'new_arrivals_button_text',
                'type' => 'text',
                'default_value' => 'View All',
                'instructions' => 'Text for the "View All" button.',
            ),
            array(
                'key' => 'field_new_arrivals_button_link',
                'label' => 'Button Link',
                'name' => 'new_arrivals_button_link',
                'type' => 'url',
                'default_value' => '#',
                'instructions' => 'URL for the "View All" button.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 3,
    ));
}
add_action('acf/init', 'shopco_register_acf_fields');

function shopco_acf_json_save_point($path) {
    $path = SHOPCO_DIR . '/acf-json';
    return $path;
}
add_filter('acf/settings/save_json', 'shopco_acf_json_save_point');

function shopco_acf_json_load_point($paths) {
    unset($paths[0]);
    $paths[] = SHOPCO_DIR . '/acf-json';
    return $paths;
}
add_filter('acf/settings/load_json', 'shopco_acf_json_load_point');

function shopco_get_star_rating_html($rating) {
    $html = '<div class="product-card__stars" aria-label="Rating: ' . esc_attr($rating) . ' out of 5">';
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<svg class="product-card__star" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 0L8.5716 4.83688H13.6574L9.5429 7.82624L11.1145 12.6631L7 9.67376L2.8855 12.6631L4.4571 7.82624L0.3426 4.83688H5.4284L7 0Z"/>
            </svg>';
        } elseif ($i - 0.5 <= $rating) {
            $html .= '<svg class="product-card__star" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 0L8.5716 4.83688H13.6574L9.5429 7.82624L11.1145 12.6631L7 9.67376L2.8855 12.6631L4.4571 7.82624L0.3426 4.83688H5.4284L7 0Z"/>
            </svg>';
        } else {
            $html .= '<svg class="product-card__star product-card__star--empty" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 0L8.5716 4.83688H13.6574L9.5429 7.82624L11.1145 12.6631L7 9.67376L2.8855 12.6631L4.4571 7.82624L0.3426 4.83688H5.4284L7 0Z"/>
            </svg>';
        }
    }
    
    $html .= '</div>';
    return $html;
}

function shopco_get_discount_percentage($regular_price, $sale_price) {
    if ($regular_price > 0 && $sale_price > 0 && $regular_price > $sale_price) {
        return round((($regular_price - $sale_price) / $regular_price) * 100);
    }
    return 0;
}

function shopco_custom_image_sizes() {
    add_image_size('product-card', 200, 200, true);
    add_image_size('hero-banner', 600, 600, false);
    add_image_size('brand-logo', 120, 30, false);
}
add_action('after_setup_theme', 'shopco_custom_image_sizes');

function shopco_cleanup_head() {
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'rest_output_link_wp_head');
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}
add_action('init', 'shopco_cleanup_head');

function shopco_dequeue_block_styles() {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-blocks-style');
    wp_dequeue_style('global-styles');
}
add_action('wp_enqueue_scripts', 'shopco_dequeue_block_styles', 100);

function shopco_woocommerce_setup() {
    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 2,
            'min_columns'     => 2,
            'max_columns'     => 2,
        ),
    ));
}
add_action('after_setup_theme', 'shopco_woocommerce_setup');
