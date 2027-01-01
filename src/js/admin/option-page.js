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

    // Existing templates use both native buttons and help icons.
    $(".wplng-settings-screen [wplng-help-box], .wplng-settings-screen [wplng-help-box-right]").each(function () {
        const trigger = $(this);
        const selector = trigger.attr("wplng-help-box") || trigger.attr("wplng-help-box-right");
        const panel = document.getElementById(selector.slice(1));
        if (!panel) {
            return;
        }

        trigger.attr({ "aria-controls": panel.id, "aria-expanded": "false" });
        if (!trigger.is("button")) {
            trigger.attr({ role: "button", tabindex: 0, "aria-label": trigger.attr("title") });
            trigger.on("keydown", function (event) {
                if (event.key === "Enter" || event.key === " ") {
                    event.preventDefault();
                    trigger.trigger("click");
                }
            });
        }
        trigger.on("click", function () {
            const expanded = trigger.attr("aria-expanded") === "true";
            trigger.attr("aria-expanded", String(!expanded));
            $(panel).stop(true, true).slideToggle(160);
        });
    });

    // Both rule editors replace the list in place. Move focus after the
    // page-specific handlers have populated the form, and restore it on cancel.
    const entries = $(".wplng-entries-screen");
    let opener;
    entries.on("click", "#wplng-new-rule-button, .wplng-rule-link-edit", function () {
        opener = this;
        const source = entries.find(".wplng-entry-original .wplng-entry-field :input:visible").get(0);
        if (source) {
            source.focus({ preventScroll: true });
            source.closest(".wplng-card").scrollIntoView({ block: "start" });
        }
    });
    entries.on("click", "#wplng-new-cancel-button, #wplng-edit-cancel-button", function () {
        if (opener) {
            opener.focus({ preventScroll: true });
            opener.scrollIntoView({ block: "nearest" });
        }
    });

    /**
     * Show / hide BETA features
     * Use konami code : ↑ ↑ ↓ ↓ ← → ← → B A
     */

    let wplngBetaToggleKey = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65];
    let wplngBetaToggleCounter = 0;

    $(document).keydown(function (e) {
        if (e.keyCode === wplngBetaToggleKey[wplngBetaToggleCounter++]) {
            if (wplngBetaToggleCounter === wplngBetaToggleKey.length) {
                wplngBetaToggleCounter = 0;
                $(".wplng-beta-hidden").toggle();
            }
        } else {
            wplngBetaToggleCounter = 0;
        }
    });

}); // End jQuery loaded event

// Capture the initialized form, after the page scripts have populated its fields.
jQuery(window).on("load", function () {
    const $ = jQuery;
    $(".wplng-settings-screen .wplng-status[data-unsaved]").each(function () {
        const status = $(this);
        const form = status.closest("form");
        const snapshot = () => form.find("[name]").not("#wplng_add_new_target_language").serialize();
        const original = snapshot();
        const saved = status.html();

        function updateStatus() {
            if (snapshot() === original) {
                status.html(saved);
            } else {
                status.text(status.attr("data-unsaved"));
            }
        }

        form.on("input change", updateStatus);
    });
});
