/*!*
 **                 _     _                         
 ** __      ___ __ | |   (_)_ __   __ _ _   _  __ _ 
 ** \ \ /\ / / '_ \| |   | | '_ \ / _` | | | |/ _` |
 **  \ V  V /| |_) | |___| | | | | (_| | |_| | (_| |
 **   \_/\_/ | .__/|_____|_|_| |_|\__, |\__,_|\__,_|
 **          |_|                  |___/             
 **
 **        -- wpLingua | WordPress plugin --
 **   Translate and make your website multilingual
 **
 **     https://github.com/julien-jacob/wplingua
 **      https://wordpress.org/plugins/wplingua/
 **              https://wplingua.com/
 **
 **/

jQuery(document).ready(function ($) {

    /**
     * Sets a cookie named "wplingua" with a value of 1.
     * The cookie expires in 30 days and is available site-wide.
     */
    function wplngRegisterCookieSet() {
        const date = new Date();
        date.setTime(date.getTime() + (30 * 24 * 60 * 60 * 1000));
        document.cookie = "wplingua=1;expires=" + date.toUTCString() + ";path=/";
    }

    wplngRegisterCookieSet();


    /**
     * Check the language select input
     */
    if (!$("#wplng-language-website").length) {
        return;
    }

    /**
     * Set HTML options for languages
     */
    let wplngHtmlLanguagesOptions = "<option disabled selected value></option>";
    wplngAllLanguages.forEach((language) => {
        wplngHtmlLanguagesOptions += '<option value="' + language.id + '">' + language.name + "</option>";
    });
    $("#wplng-language-website").html(wplngHtmlLanguagesOptions);
    $("#wplng-language-target").html(wplngHtmlLanguagesOptions);


    /**
     * Set default option for website language
     */
    $("#wplng-language-website option[value=" + $("#wplng-website-locale").text() + "]").attr("selected", true);


    // Keep the placeholder disabled and prevent selecting the source as a target.
    $("#wplng-language-website").on("change", function () {
        const source = $(this).val();
        const target = $("#wplng-language-target");
        if (target.val() === source) {
            target.val("");
        }
        target.find("option").each(function () {
            this.disabled = !this.value || this.value === source;
        });
    }).trigger("change");

    // Only collect a request after the browser has validated this form.
    $("#wplng-get-api-key").on("submit", function () {
        let registerData = {
            request: 'register',
            mail_address: $("#wplng-email").val(),
            website: $("#wplng-website-url").val(),
            language_original: $("#wplng-language-website").val(),
            languages_target: $("#wplng-language-target").val(),
            accept_eula: $("#wplng-accept-eula").is(':checked')
        };

        $("#wplng_request_free_key").val(JSON.stringify(registerData));
    });

    /**
    * Smooth scrolling to page anchor on click
    **/
    $("a[href*='#wplng-']:not([href='#'])").click(function () {
        if (
            location.hostname == this.hostname
            && this.pathname.replace(/^\//, "") == location.pathname.replace(/^\//, "")
        ) {
            let anchor = $(this.hash);
            anchor = anchor.length ? anchor : $("[name=" + this.hash.slice(1) + "]");
            if (anchor.length) {
                $("html, body").animate({ scrollTop: anchor.offset().top - 50 }, 1000);
            }
        }
    });

}); // End jQuery loaded event
