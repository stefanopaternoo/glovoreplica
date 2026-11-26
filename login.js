function validazione(event) {
    const form = event.currentTarget;
    const username = form.username.value.trim();
    const password = form.password.value.trim();

    if (username.length === 0 || password.length === 0) {
        alert("Compila tutti i campi per accedere.");
        event.preventDefault();
    }
}

const form = document.forms['nome_form'];
form.addEventListener('submit', validazione);