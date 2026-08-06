(function ($) {
    "use strict";

    /**
     * Available Models
     */
     
     const models = {

    openai: [
        "gpt-5.6",
        "gpt-5.6-sol",
        "gpt-5.6-terra",
        "gpt-5.6-luna"
    ],

    gemini: [
        "gemini-2.5-pro",
        "gemini-2.5-flash",
        "gemini-2.5-flash-lite"
    ],

    openrouter: [
        "openai/gpt-5.6",
        "openai/gpt-5.6-luna",
        "openai/gpt-5.6-terra",
        "google/gemini-2.5-pro",
        "google/gemini-2.5-flash",
        "anthropic/claude-sonnet-4"
    ]

};



    /**
     * Populate Model Dropdown
     */
    function loadModels(provider) {

        let modelSelect = $("#sr_ai_model");
        let selected = modelSelect.val();

        modelSelect.empty();

        if (!models[provider]) {
            return;
        }

        $.each(models[provider], function (index, model) {

            modelSelect.append(
                $("<option>", {
                    value: model,
                    text: model
                })
            );

        });

        if (models[provider].includes(selected)) {
            modelSelect.val(selected);
        }

    }


    /**
     * Provider Changed
     */
    $("#sr_ai_provider").on("change", function () {

        loadModels($(this).val());

    });


    /**
     * Initial Load
     */
    loadModels($("#sr_ai_provider").val());


    /**
     * Show / Hide API Key
     */
    $("#toggle-api-key").on("click", function () {

        let input = $("#sr_ai_api_key");

        if (input.attr("type") === "password") {

            input.attr("type", "text");

            $(this).text("Hide");

        } else {

            input.attr("type", "password");

            $(this).text("Show");

        }

    });


})(jQuery);