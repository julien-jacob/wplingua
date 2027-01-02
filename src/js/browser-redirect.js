/**
 *                 _     _                         
 * __      ___ __ | |   (_)_ __   __ _ _   _  __ _ 
 * \ \ /\ / / '_ \| |   | | '_ \ / _` | | | |/ _` |
 *  \ V  V /| |_) | |___| | | | | (_| | |_| | (_| |
 *   \_/\_/ | .__/|_____|_|_| |_|\__, |\__,_|\__,_|
 *          |_|                  |___/             
 *
 *        -- wpLingua | WordPress plugin --
 *   Translate and make your website multilingual
 *
 *     https://github.com/julien-jacob/wplingua
 *      https://wordpress.org/plugins/wplingua/
 *              https://wplingua.com/
 *
 **/

(function () {

    "use strict";

    const userLang = navigator.language.slice(0, 2).toLowerCase();
    const currentPageLang = document.documentElement.lang.slice(0, 2).toLowerCase();
    const cookieName = 'wplingua-lang';

    // Respect the language already chosen through the switcher.
    const hasPreference = document.cookie.split(';').some(cookie => cookie.trim().startsWith(cookieName + '='));
    if (currentPageLang === userLang || hasPreference) {
        return;
    }

    const { cookiePath, urls } = document.currentScript.dataset;
    let targetUrl = JSON.parse(urls)[userLang];

    // When hreflang is enabled, wpLingua already printed the target URLs in the head.
    if (!targetUrl) {
        const links = document.querySelectorAll('link[rel="alternate"][hreflang]');
        const target = Array.from(links).find(link => link.getAttribute('hreflang') === userLang);
        targetUrl = target && target.href;
    }

    if (targetUrl && targetUrl !== window.location.href) {
        const expires = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000);
        document.cookie = cookieName + '=' + userLang + '; expires=' + expires.toUTCString() + '; path=' + cookiePath;
        window.location.href = targetUrl;
    }
})();
