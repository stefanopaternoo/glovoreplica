// =======================================================
// --- FUNZIONI GENERICHE PER FETCH (Come da slide) ---
// =======================================================
function onResponse(response) {
    if (!response.ok) {
        console.log('Risposta non valida');
        return null;
    }
    return response.json();
}

function onError(error) {
    console.log('Errore nella fetch: ' + error);
}

// =======================================================
// --- SEZIONE HOME PAGE (Negozi, API 1, Modale, Carrello) ---
// =======================================================
const storePlaceholder = document.body.dataset.storePlaceholder;
const STORES = [
    { title: 'Burger King', category: 'cibo', image: storePlaceholder, tag: 'Hamburger • ★ 4.5', info: 'Consegna in 20-30 min • Ordine minimo 10€' },
    { title: 'Pizzeria Da Mario', category: 'cibo', image: storePlaceholder, tag: 'Pizza • ★ 4.8', info: 'Consegna in 15-25 min • Forno a legna' },
    { title: 'Carrefour Express', category: 'spesa', image: storePlaceholder, tag: 'Supermercato • ★ 4.7', info: 'Consegna in 25-35 min • Spesa a domicilio' },
    { title: 'Farmacia Centrale', category: 'farmacia', image: storePlaceholder, tag: 'Farmacia • ★ 4.9', info: 'Consegna in 15-20 min • Farmaci da banco' }
];

const storesContainer = document.querySelector('#stores-container');
const searchInput = document.querySelector('#search-input');
const modalView = document.querySelector('#modal-view');
const isLoggedIn = document.body.dataset.loggedIn === 'true';
const csrfToken = document.body.dataset.csrfToken;
const profileUrl = document.body.dataset.profileUrl;
const favoriteUrl = document.body.dataset.favoriteUrl;
const checkoutUrl = document.body.dataset.checkoutUrl;
const emptyHeartUrl = document.body.dataset.heartEmptyUrl;
const filledHeartUrl = document.body.dataset.heartFilledUrl;
const favoriteTitles = new Set();
const favoriteFeedback = document.querySelector('#favorite-feedback');
let favoritesLoaded = !isLoggedIn;

function aggiornaIconaPreferito(button, isFavorite) {
    const icon = button.querySelector('img');
    icon.src = isFavorite ? filledHeartUrl : emptyHeartUrl;
    button.setAttribute('aria-pressed', String(isFavorite));
    button.setAttribute('aria-label', isFavorite ? 'Rimuovi dai preferiti' : 'Aggiungi ai preferiti');
}

function aggiornaIconePreferiti(title) {
    document.querySelectorAll('.fav-toggle').forEach(function(button) {
        if (button.dataset.title === title) {
            aggiornaIconaPreferito(button, favoriteTitles.has(title));
        }
    });
}

async function gestisciPreferito(event) {
    event.stopPropagation();
    const button = event.currentTarget;
    const card = button.closest('.store-card');
    const isFavorite = favoriteTitles.has(card.dataset.title);
    const action = isFavorite ? 'remove' : 'add';
    button.disabled = true;

    try {
        const response = await fetch(favoriteUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify({
                action: action,
                title: card.dataset.title,
                image: card.dataset.image,
                tag: card.dataset.info
            })
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Impossibile aggiornare i preferiti.');
        }

        if (isFavorite) {
            favoriteTitles.delete(card.dataset.title);
        } else {
            favoriteTitles.add(card.dataset.title);
        }
        aggiornaIconePreferiti(card.dataset.title);
        favoriteFeedback.textContent = '';
    } catch (error) {
        favoriteFeedback.textContent = error.message || 'Impossibile aggiornare i preferiti.';
    } finally {
        button.disabled = false;
    }
}

function apriModale(event) {
    if (!modalView) return;
    const cardCliccata = event.currentTarget;
    modalView.innerHTML = '';

    const immagineGrande = document.createElement('img');
    immagineGrande.src = cardCliccata.dataset.image;

    document.body.classList.add('no-scroll');
    modalView.style.top = window.pageYOffset + 'px';

    modalView.appendChild(immagineGrande);
    modalView.classList.remove('hidden');
}

function chiudiModale() {
    if (!modalView) return;
    document.body.classList.remove('no-scroll');
    modalView.classList.add('hidden');
    modalView.innerHTML = '';
}

if (modalView) {
    modalView.addEventListener('click', chiudiModale);
}

function caricaNegozi(listaNegozi, svuota = true) {
    if (!storesContainer) return;
    if (svuota) {
        storesContainer.innerHTML = '';
    }

    for (const store of listaNegozi) {
        const card = document.createElement('article');
        card.classList.add('store-card');
        card.dataset.title = store.title;
        card.dataset.image = store.image;
        card.dataset.info = store.info || store.tag;
        card.addEventListener('click', apriModale);

        const img = document.createElement('img');
        img.src = store.image;
        img.classList.add('cover');

        const title = document.createElement('h3');
        title.textContent = store.title;

        const tag = document.createElement('p');
        tag.textContent = store.tag;

        card.appendChild(img);
        if (isLoggedIn) {
            const favButton = document.createElement('button');
            favButton.type = 'button';
            favButton.className = 'fav-toggle';
            favButton.dataset.title = store.title;
            favButton.disabled = !favoritesLoaded;
            favButton.addEventListener('click', gestisciPreferito);

            const favIcon = document.createElement('img');
            favIcon.src = emptyHeartUrl;
            favIcon.alt = '';
            favButton.appendChild(favIcon);
            aggiornaIconaPreferito(favButton, favoriteTitles.has(store.title));
            card.appendChild(favButton);
        }
        card.appendChild(title);
        card.appendChild(tag);

        storesContainer.appendChild(card);
    }
}

function onJsonCibo(json) {
    if (!json || !json.meals) {
        return;
    }

    const risultatiAPI = [];
    for (const meal of json.meals) {
        risultatiAPI.push({
            title: meal.strMeal,
            category: 'cibo',
            image: meal.strMealThumb,
            tag: meal.strCategory + ' • API Result',
            info: meal.strCategory + ' (' + meal.strArea + ')'
        });
    }

    caricaNegozi(risultatiAPI, false);
}

function cercaNegoziEApi(event) {
    const testo = event.currentTarget.value.toLowerCase().trim();

    const risultatiLocali = [];
    for (const store of STORES) {
        if (store.title.toLowerCase().indexOf(testo) !== -1) {
            risultatiLocali.push(store);
        }
    }
    caricaNegozi(risultatiLocali, true);

    if (testo.length >= 2) {
        const urlAPI1 = 'https://www.themealdb.com/api/json/v1/1/search.php?s=' + encodeURIComponent(testo);
        fetch(urlAPI1).then(onResponse, onError).then(onJsonCibo);
    }
}

if (storesContainer) {
    caricaNegozi(STORES);
}

async function caricaPreferiti() {
    try {
        const response = await fetch(profileUrl, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Impossibile caricare i preferiti.');
        }

        data.favorites.forEach(function(favorite) {
            favoriteTitles.add(favorite.store_title);
        });
        document.querySelectorAll('.fav-toggle').forEach(function(button) {
            button.disabled = false;
            aggiornaIconaPreferito(button, favoriteTitles.has(button.dataset.title));
        });
        favoritesLoaded = true;
    } catch (error) {
        favoritesLoaded = true;
        document.querySelectorAll('.fav-toggle').forEach(function(button) {
            button.disabled = false;
        });
        favoriteFeedback.textContent = error.message || 'Impossibile caricare i preferiti.';
    }
}

if (isLoggedIn) {
    caricaPreferiti();
}

if (searchInput) {
    searchInput.addEventListener('keyup', cercaNegoziEApi);
}

// Reindirizzamento al checkout dalla home
const checkoutBtn = document.querySelector('#checkout-btn');
if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function() {
        window.location.href = checkoutUrl;
    });
}

const cartIconContainer = document.querySelector('#cart-icon-container');
if (cartIconContainer) {
    cartIconContainer.addEventListener('click', function() {
        window.location.href = checkoutUrl;
    });
    cartIconContainer.addEventListener('keydown', function(event) {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            window.location.href = checkoutUrl;
        }
    });
}

// =======================================================
// --- SEZIONE CHECKOUT PAGE (API 2 ExchangeRate & Pagamento) ---
// =======================================================
const paymentForm = document.querySelector('#payment-form');
const paymentResult = document.querySelector('#payment-result');
const currencySelect = document.querySelector('#currency-select');
const payButton = document.querySelector('#pay-button');
const convertedTotalInfo = document.querySelector('#converted-total-info');

const IMPORTO_BASE_EUR = 25.00;

function onJsonCambio(json) {
    if (!json || !json.rates) {
        return;
    }

    const valuta = currencySelect.value;
    if (json.rates[valuta]) {
        const tasso = json.rates[valuta];
        const totaleConvertito = (IMPORTO_BASE_EUR * tasso).toFixed(2);

        convertedTotalInfo.textContent = 'Totale convertito: ' + totaleConvertito + ' ' + valuta + ' (Tasso: ' + tasso + ')';
        convertedTotalInfo.classList.remove('hidden');

        payButton.textContent = 'Paga ' + totaleConvertito + ' ' + valuta;
    }
}

function aggiornaValuta() {
    const valuta = currencySelect.value;

    if (valuta === 'EUR') {
        convertedTotalInfo.classList.add('hidden');
        payButton.textContent = 'Paga 25,00 €';
        return;
    }

    const urlAPI2 = 'https://open.er-api.com/v6/latest/EUR';
    fetch(urlAPI2).then(onResponse, onError).then(onJsonCambio);
}

if (currencySelect) {
    currencySelect.addEventListener('change', aggiornaValuta);
}

if (paymentForm) {
    paymentForm.addEventListener('submit', function(event) {
        event.preventDefault();
        
        const nomeCliente = document.querySelector('#name').value.trim();
        paymentResult.textContent = 'Grazie ' + nomeCliente + '! Pagamento di ' + payButton.textContent.replace('Paga ', '') + ' completato con successo.';
        paymentResult.classList.remove('hidden');
        paymentResult.classList.add('payment-success');
        
        paymentForm.reset();
        convertedTotalInfo.classList.add('hidden');
        payButton.textContent = 'Paga 25,00 €';
    });
}