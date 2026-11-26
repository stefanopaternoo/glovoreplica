const profileStatus = document.querySelector('#profile-status');
const profileFavorites = document.querySelector('#profile-favorites');
const profileOrders = document.querySelector('#profile-orders');
const csrfToken = document.body.dataset.csrfToken;
const profileUrl = document.body.dataset.profileUrl;
const favoriteUrl = document.body.dataset.favoriteUrl;

async function richiestaProfilo(url, options) {
    const response = await fetch(url, options);
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || 'Impossibile caricare i dati del profilo.');
    }

    return data;
}

function mostraPreferiti(favorites) {
    profileFavorites.replaceChildren();
    document.querySelector('#empty-favorites').classList.toggle('hidden', favorites.length > 0);

    favorites.forEach(function(favorite) {
        const card = document.createElement('article');
        card.className = 'profile-favorite-card';

        const image = document.createElement('img');
        image.src = favorite.store_image;
        image.alt = '';

        const details = document.createElement('div');
        details.className = 'profile-favorite-details';

        const title = document.createElement('h3');
        title.textContent = favorite.store_title;

        const tag = document.createElement('p');
        tag.textContent = favorite.store_tag;

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'profile-remove-favorite';
        removeButton.textContent = 'Rimuovi';
        removeButton.addEventListener('click', function() {
            rimuoviPreferito(favorite.store_title, removeButton);
        });

        details.append(title, tag, removeButton);
        card.append(image, details);
        profileFavorites.appendChild(card);
    });
}

function mostraOrdini(orders) {
    profileOrders.replaceChildren();
    document.querySelector('#empty-orders').classList.toggle('hidden', orders.length > 0);

    orders.forEach(function(order) {
        const item = document.createElement('li');
        const total = Number(order.total_eur).toFixed(2);
        item.textContent = 'Ordine #' + order.id + ' - ' + total + ' ' + order.currency + ' - ' + order.created_at;
        profileOrders.appendChild(item);
    });
}

async function caricaProfilo() {
    profileStatus.classList.remove('has-error');
    profileStatus.textContent = 'Caricamento del profilo...';

    try {
        const data = await richiestaProfilo(profileUrl, {
            headers: { 'Accept': 'application/json' }
        });

        document.querySelector('#profile-name').textContent = data.user.nome;
        document.querySelector('#profile-surname').textContent = data.user.cognome;
        document.querySelector('#profile-username').textContent = data.user.username;
        document.querySelector('#profile-email').textContent = data.user.email;
        mostraPreferiti(data.favorites);
        mostraOrdini(data.orders);
        profileStatus.textContent = '';
    } catch (error) {
        profileStatus.classList.add('has-error');
        profileStatus.textContent = error.message || 'Impossibile caricare i dati del profilo.';
    }
}

async function rimuoviPreferito(title, button) {
    button.disabled = true;
    profileStatus.classList.remove('has-error');

    try {
        await richiestaProfilo(favoriteUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify({ action: 'remove', title: title })
        });
        await caricaProfilo();
    } catch (error) {
        button.disabled = false;
        profileStatus.classList.add('has-error');
        profileStatus.textContent = error.message || 'Impossibile rimuovere il preferito.';
    }
}

caricaProfilo();
