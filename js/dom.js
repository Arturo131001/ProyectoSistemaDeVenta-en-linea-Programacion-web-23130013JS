document.addEventListener("DOMContentLoaded", () => {

    // -----------------------------------------------------------
    //  DOM 1 — VALIDACIÓN VISUAL EN TIEMPO REAL DEL EMAIL
    // -----------------------------------------------------------
    const emailInput = document.getElementById("email");
    if (emailInput) {
        const msg = document.createElement("small");
        msg.style.display = "block";
        msg.style.marginTop = "5px";
        emailInput.parentNode.appendChild(msg);

        emailInput.addEventListener("input", () => {
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (emailInput.value.trim() === "") {
                msg.textContent = "";
                emailInput.style.borderColor = "";
            }
            else if (regexEmail.test(emailInput.value)) {
                msg.textContent = "✔ Correo válido";
                msg.style.color = "#28a745";
                emailInput.style.borderColor = "#28a745";
            } else {
                msg.textContent = "✘ Correo inválido";
                msg.style.color = "red";
                emailInput.style.borderColor = "red";
            }
        });
    }



    // -----------------------------------------------------------
    //  DOM 2 — BOTÓN PARA MOSTRAR/OCULTAR CONTRASEÑA
    // -----------------------------------------------------------
    const passInput = document.getElementById("password");
    if (passInput) {
        // Crear botón
        const btn = document.createElement("span");
        btn.textContent = "👁";
        btn.style.cursor = "pointer";
        btn.style.marginLeft = "10px";
        btn.style.userSelect = "none";
        btn.style.fontSize = "20px";

        // Insertarlo junto al input
        passInput.parentNode.appendChild(btn);

        btn.addEventListener("click", () => {
            if (passInput.type === "password") {
                passInput.type = "text";
                btn.textContent = "🙈";
            } else {
                passInput.type = "password";
                btn.textContent = "👁";
            }
        });
    }



    // -----------------------------------------------------------
    //  DOM 3 — RESALTAR EL MÉTODO DE PAGO SELECCIONADO
    // -----------------------------------------------------------
    const radios = document.getElementsByName("metodo_pago");
    if (radios.length > 0) {
        radios.forEach(radio => {
            radio.addEventListener("change", () => {
                radios.forEach(r => {
                    r.parentNode.style.background = "";
                    r.parentNode.style.padding = "5px";
                    r.parentNode.style.borderRadius = "5px";
                });

                radio.parentNode.style.background = "#222";
                radio.parentNode.style.color = "white";
                radio.parentNode.style.padding = "8px";
                radio.parentNode.style.borderRadius = "5px";
            });
        });
    }

});
