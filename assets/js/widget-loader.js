/**
 * SR AI Agent
 * Widget Loader
 */

(function () {

    "use strict";

    document.addEventListener("DOMContentLoaded", function () {

        if (document.getElementById("sr-ai-widget")) {
            return;
        }

        const widget = document.createElement("div");
        widget.id = "sr-ai-widget";

        document.body.appendChild(widget);

    });

})();