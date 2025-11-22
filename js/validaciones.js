document.addEventListener("DOMContentLoaded", () => {

    // -------------------------
    // VALIDACIÓN REGISTRO
    // -------------------------
    const formRegistro = document.querySelector("form[action='registro.php']");
    if (formRegistro) {
        
        formRegistro.addEventListener("submit", (e) => {

            const nombre = document.getElementById("nombres").value.trim();
            const apellidos = document.getElementById("apellidos").value.trim();
            const email = document.getElementById("email").value.trim();
            const telefono = document.getElementById("telefono").value.trim();
            const pass = document.getElementById("password").value;
            const conf = document.getElementById("confirmar").value;

            const regexNombre = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]{3,}$/;
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const regexTel = /^\d{10}$/;

            if (!regexNombre.test(nombre)) {
                alert("El nombre solo debe contener letras y mínimo 3 caracteres.");
                e.preventDefault();
                return;
            }

            if (!regexNombre.test(apellidos)) {
                alert("Los apellidos solo deben contener letras y mínimo 3 caracteres.");
                e.preventDefault();
                return;
            }

            if (!regexEmail.test(email)) {
                alert("Correo electrónico inválido.");
                e.preventDefault();
                return;
            }

            if (telefono !== "" && !regexTel.test(telefono)) {
                alert("El teléfono debe tener 10 dígitos.");
                e.preventDefault();
                return;
            }

            if (pass.length < 6) {
                alert("La contraseña debe tener al menos 6 caracteres.");
                e.preventDefault();
                return;
            }

            if (pass !== conf) {
                alert("Las contraseñas no coinciden.");
                e.preventDefault();
                return;
            }
        });
    }

    // -------------------------
    // VALIDACIÓN LOGIN
    // -------------------------
    const formLogin = document.querySelector("form[action='login.php']");
    if (formLogin) {

        formLogin.addEventListener("submit", (e) => {
            const email = document.getElementById("email").value.trim();
            const pass = document.getElementById("password").value;

            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!regexEmail.test(email)) {
                alert("Correo electrónico inválido.");
                e.preventDefault();
                return;
            }

            if (pass.length < 6) {
                alert("La contraseña debe ser válida.");
                e.preventDefault();
                return;
            }
        });
    }

    // -------------------------
    // VALIDACIÓN PAGO
    // -------------------------
    const formPago = document.querySelector("form[action='finalizar.php']");
    if (formPago) {

        formPago.addEventListener("submit", (e) => {
            const radios = document.getElementsByName("metodo_pago");
            let seleccionado = false;

            radios.forEach(r => { if (r.checked) seleccionado = true; });

            if (!seleccionado) {
                alert("Selecciona un método de pago.");
                e.preventDefault();
            }
        });
    }
});

