# SHOP.CO Mobile Homepage (Custom WordPress Theme)

This repository contains a full custom WordPress theme designed to accurately replicate the **SHOP.CO** e-commerce mobile homepage. Built using a modern and clean component-based architecture, the entire homepage has been made completely dynamic using **Advanced Custom Fields (ACF)** and **WooCommerce**.

## 🚀 Features

*   **Pixel-Perfect Mobile UI:** Faithfully recreates the mobile Figma design layout using lightweight, semantic HTML and vanilla CSS.
*   **Fully Dynamic CMS:** Business users can effortlessly update content, images, headings, and links from the WordPress admin panel without touching code.
*   **Announcement Bar & Hero Banner:** Fully dynamic fields built into the backend.
*   **Brand Logos Strip:** A repeatable ACF field allowing the business owner to add, remove, and swap white transparency brand logos at will.
*   **WooCommerce Integration (New Arrivals):** Automatically pulling actual connected product details (real prices, sale tags, and dynamic star rating SVGs) into the New Arrivals display.
*   **ACF Local JSON:** The field configurations have been stored inside the `acf-json` folder, allowing for native synchronization across environments.

## 🛠️ Tech Stack & Methodology

*   **Platform:** WordPress 6.x
*   **Plugins:** Advanced Custom Fields (ACF), WooCommerce
*   **Styling:** Vanilla CSS (employing the **BEM** - Block Element Modifier convention)
*   **Architecture:** Modular template parts (i.e. `get_template_part('template-parts/hero-banner')`)

## ⚙️ Installation & Local Setup

1.  **Environment Setup:** Spin up a new local WordPress installation using an environment tool like [Local WP](https://localwp.com/).
2.  **Add Theme:** Navigate to `app/public/wp-content/themes/` and paste this entire `shopco-theme` repository folder.
3.  **Activate Theme:** Log into the WordPress Admin Panel, go to **Appearance > Themes**, and activate the **ShopCO** theme.
4.  **Install Required Plugins:** Ensure that **Advanced Custom Fields** and **WooCommerce** are both installed and activated.
5.  **Page Setup:** Create a new page titled "HOME" and set it as your static homepage under **Settings > Reading**.
6.  **Add Your Content:** Navigate to your **HOME** page in Pages, scroll down to the new ACF Meta Boxes, and input your dummy content and images!

## 🧩 Theme File Structure
*   `style.css` - Global theme definitions, CSS Custom Properties (variables), and all BEM class styles.
*   `functions.php` - Enqueueing native assets, building ACF location rules, and custom WooCommerce helper logic/hooks.
*   `front-page.php` - Homepage composition pulling the distinct PHP component sections.
*   `template-parts/` - The individual logic for each section (Announcement Bar, Hero Banner, Brand Logos, New Arrivals).
