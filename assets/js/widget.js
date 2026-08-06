    document.addEventListener("DOMContentLoaded", function () {

        const button = document.getElementById("sr-ai-widget-button");
        const box = document.getElementById("sr-ai-widget-box");
        const close = document.getElementById("sr-ai-widget-close");
        const send = document.getElementById("sr-ai-widget-send");
        const input = document.getElementById("sr-ai-widget-input");
        const messages = document.getElementById("sr-ai-widget-messages");

        if (!button || !box) return;

        button.addEventListener("click", () => {
            box.style.display = "block";
            button.style.display = "none";
            input.focus();
        });

        close.addEventListener("click", () => {
            box.style.display = "none";
            button.style.display = "block";
        });

        input.addEventListener("keydown", function (e) {
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();
                send.click();
            }
        });

        send.addEventListener("click", async function () {

            const message = input.value.trim();

            if (!message || send.disabled) {
                return;
            }

            messages.innerHTML += `<div class="sr-ai-message"><strong>You:</strong> ${message}</div>`;
            messages.scrollTop = messages.scrollHeight;

            input.value = "";
            send.disabled = false;
            send.innerText = "Send";

            const loading = document.createElement("div");
            loading.className = "sr-ai-message";
            loading.innerHTML = `
              <strong>AI:</strong>
              <span class="sr-ai-typing">
             <span></span>
             <span></span>
             <span></span>
             </span>
            `;
            messages.appendChild(loading);

            try {

                const response = await fetch(sr_ai_agent.ajax_url, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body:
                        "action=sr_ai_chat" +
                        "&nonce=" + encodeURIComponent(sr_ai_agent.nonce) +
                        "&message=" + encodeURIComponent(message)
                });

                const data = await response.json();

                loading.remove();

                const ai = document.createElement("div");
                ai.className = "sr-ai-message";
                ai.innerHTML = "<strong>AI:</strong> <span></span>";
                messages.appendChild(ai);

                const target = ai.querySelector("span");
                const text = data.success ? data.data.message : data.data.message;

                let i = 0;

                const typing = setInterval(function () {

                    target.textContent += text.charAt(i);
                    i++;

                    messages.scrollTop = messages.scrollHeight;

                    if (i >= text.length) {

                        clearInterval(typing);

                        send.disabled = false;
                        send.innerText = "Send";
                        input.focus();

                    }

                }, 15);

            } catch (error) {

                loading.remove();

                messages.innerHTML += '<div class="sr-ai-message"><strong>Error:</strong> Request failed.</div>';

                send.disabled = false;
                send.innerText = "Send";

            }

        });

    });
