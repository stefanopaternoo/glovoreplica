const formStatus = {
    nome: false,
    cognome: false,
    username: false,
    email: false,
    password: false,
    confirm_password: false
};

function checkName(event) {
    const input = event.currentTarget;
    const span = input.parentNode.parentNode.querySelector('span');
    if (input.value.trim().length > 0) {
        formStatus[input.name] = true;
        span.classList.add('hidden');
    } else {
        formStatus[input.name] = false;
        span.classList.remove('hidden');
    }
}

function onResponse(response) {
    if (!response.ok) throw new Error('Verifica non disponibile');
    return response.json();
}

function jsonCheckUsername(json) {
    const input = document.querySelector('input[name="username"]');
    const span = input.parentNode.parentNode.querySelector('span');
    if (!json.exists) {
        formStatus.username = true;
        span.classList.add('hidden');
    } else {
        formStatus.username = false;
        span.textContent = "Nome utente già utilizzato";
        span.classList.remove('hidden');
    }
}

function checkUsername(event) {
    const input = event.currentTarget;
    const span = input.parentNode.parentNode.querySelector('span');
    const form = input.form;

    if (!/^[a-zA-Z0-9_]{1,15}$/.test(input.value)) {
        span.textContent = "Sono ammesse lettere, numeri e underscore. Max 15 caratteri";
        span.classList.remove('hidden');
        formStatus.username = false;
    } else {
        fetch(form.dataset.checkUsername + "?q=" + encodeURIComponent(input.value), {
            headers: { 'Accept': 'application/json' }
        })
            .then(onResponse)
            .then(jsonCheckUsername)
            .catch(function() {
                span.textContent = "Impossibile verificare il nome utente. Riprova.";
                span.classList.remove('hidden');
            });
    }
}

function jsonCheckEmail(json) {
    const input = document.querySelector('input[name="email"]');
    const span = input.parentNode.parentNode.querySelector('span');
    if (!json.exists) {
        formStatus.email = true;
        span.classList.add('hidden');
    } else {
        formStatus.email = false;
        span.textContent = "Email già utilizzata";
        span.classList.remove('hidden');
    }
}

function checkEmail(event) {
    const input = event.currentTarget;
    const span = input.parentNode.parentNode.querySelector('span');
    const form = input.form;

    if (!/^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/.test(String(input.value).toLowerCase())) {
        span.textContent = "Email non valida";
        span.classList.remove('hidden');
        formStatus.email = false;
    } else {
        fetch(form.dataset.checkEmail + "?q=" + encodeURIComponent(String(input.value).toLowerCase()), {
            headers: { 'Accept': 'application/json' }
        })
            .then(onResponse)
            .then(jsonCheckEmail)
            .catch(function() {
                span.textContent = "Impossibile verificare l'email. Riprova.";
                span.classList.remove('hidden');
            });
    }
}

function checkPassword(event) {
    const input = event.currentTarget;
    const span = input.parentNode.parentNode.querySelector('span');
    if (input.value.length >= 8) {
        formStatus.password = true;
        span.classList.add('hidden');
    } else {
        formStatus.password = false;
        span.classList.remove('hidden');
    }
    checkConfirmPassword();
}

function checkConfirmPassword() {
    const input = document.querySelector('input[name="password_confirmation"]');
    const span = input.parentNode.parentNode.querySelector('span');
    if (input.value === document.querySelector('input[name="password"]').value && input.value.length >= 8) {
        formStatus.confirm_password = true;
        span.classList.add('hidden');
    } else {
        formStatus.confirm_password = false;
        span.classList.remove('hidden');
    }
}

function checkSignup(event) {
    const form = event.currentTarget;
    const nome = document.querySelector('input[name="nome"]');
    const cognome = document.querySelector('input[name="cognome"]');
    nome.dispatchEvent(new Event('blur'));
    cognome.dispatchEvent(new Event('blur'));
    checkConfirmPassword();

    if (!form.checkValidity() || !nome.value.trim() || !cognome.value.trim() ||
        document.querySelector('input[name="password"]').value !==
        document.querySelector('input[name="password_confirmation"]').value) {
        event.preventDefault();
        form.reportValidity();
    }
}

document.querySelector('input[name="nome"]').addEventListener('blur', checkName);
document.querySelector('input[name="cognome"]').addEventListener('blur', checkName);
document.querySelector('input[name="username"]').addEventListener('blur', checkUsername);
document.querySelector('input[name="email"]').addEventListener('blur', checkEmail);
document.querySelector('input[name="password"]').addEventListener('blur', checkPassword);
document.querySelector('input[name="password_confirmation"]').addEventListener('blur', checkConfirmPassword);
document.forms['signup'].addEventListener('submit', checkSignup);