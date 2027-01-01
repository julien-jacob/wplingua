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

    const wplngEditor = $("#wplng-slug-editor");

    /**
     * Expand wpLingua sub-menu
     */

    $("#toplevel_page_wplingua-settings")
        .removeClass("wp-not-current-submenu")
        .addClass("wp-has-current-submenu");

    $("a.toplevel_page_wplingua-settings")
        .addClass("wp-menu-open")
        .addClass("wp-has-current-submenu");

    /**
     * Slugs are single-line fields. Only actual edits should mark them as reviewed.
     */
    wplngEditor.find(".wplng-edit-language").each(function () {
        const row = $(this);
        const field = row.find(".wplng-slug-input");
        const review = row.find(".wplng-mark-as-reviewed input");
        const generate = row.find(".wplng-generate");
        const spin = row.find(".wplng-generate-spin");

        function updateStatus() {
            const empty = !field.val().trim();
            const reviewed = !empty && review.prop("checked");
            row.toggleClass("wplng-status-ungenerated", empty)
                .toggleClass("wplng-status-reviewed", reviewed)
                .toggleClass("wplng-status-generated", !empty && !reviewed);
        }

        review.prop("disabled", !field.val().trim()).on("change", updateStatus);
        field.on("input", function () {
            const empty = !this.value.trim();
            review.prop("checked", !empty).prop("disabled", empty);
            updateStatus();
        });

        function generationFailed() {
            spin.removeClass("dashicons-update wplng-spin").addClass("dashicons-no");
            generate.prop("disabled", false);
        }

        generate.on("click", function () {
            const source = wplngEditor.find("#wplng-original-language").attr("wplng-lang");
            const target = row.attr("wplng-lang");
            const text = wplngEditor.find("#wplng-source").html();
            if (!source || !target || !text || this.disabled) {
                return;
            }

            const initialText = field.val();
            generate.prop("disabled", true);
            spin.removeClass("dashicons-no").addClass("dashicons-update wplng-spin").show();

            $.ajax({
                url: wplngI18nSlug.ajaxUrl,
                method: "POST",
                data: {
                    action: "wplng_ajax_slug",
                    text: text,
                    language_source: source,
                    language_target: target
                },
                success: function (response) {
                    if (!response || !response.success) {
                        generationFailed();
                        return;
                    }

                    // Keep any edits made while generation was pending.
                    if (field.val() === initialText) {
                        field.val(response.data).trigger("input");
                    }
                    spin.hide();
                    setTimeout(function () {
                        generate.prop("disabled", false);
                    }, 8000);
                },
                error: generationFailed
            });
        });
    });

    // Compare the actual fields, including review switches, when leaving the post.
    const fields = wplngEditor.find(".wplng-edit-language input");
    const initialValues = fields.serialize();
    let submitting = false;

    wplngEditor.closest("form").on("submit", function () {
        submitting = true;
    });

    $(window).on("beforeunload", function (event) {
        if (!submitting && fields.serialize() !== initialValues) {
            event.preventDefault();
            return wplngI18nSlug.message.exitPage;
        }
    });
});
