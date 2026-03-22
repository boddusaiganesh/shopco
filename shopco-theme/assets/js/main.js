/**
 * ShopCO Theme - Main JavaScript
 *
 * Handles:
 * - Announcement bar close functionality
 * - Hamburger menu toggle (placeholder)
 *
 * @package ShopCO
 */

(function () {
    'use strict';

    function initAnnouncementBar() {
        const bar = document.getElementById('announcement-bar');
        const closeBtn = bar?.querySelector('.announcement-bar__close');

        if (!bar || !closeBtn) return;

        closeBtn.addEventListener('click', function () {
            bar.classList.add('is-hidden');
            try {
                sessionStorage.setItem('shopco_announcement_dismissed', 'true');
            } catch (e) {
            }
        });

        try {
            if (sessionStorage.getItem('shopco_announcement_dismissed') === 'true') {
                bar.classList.add('is-hidden');
            }
        } catch (e) {
        }
    }

    function initHamburgerMenu() {
        const hamburger = document.querySelector('.site-header__hamburger');

        if (!hamburger) return;

        hamburger.addEventListener('click', function () {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
        });
    }

    function init() {
        initAnnouncementBar();
        initHamburgerMenu();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
