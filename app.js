// Referencias a los elementos del DOM
const searchButton = document.getElementById('searchButton');
const searchInput = document.getElementById('searchInput');
const resultsContainer = document.getElementById('resultsContainer');


document.addEventListener('DOMContentLoaded', fetchPopularGames);

searchButton.addEventListener('click', performSearch);
searchInput.addEventListener('keyup', (e) => { 
    if (e.key === 'Enter') performSearch(); 
});

function fetchPopularGames() {
    resultsContainer.className = 'modo-grilla';
    resultsContainer.innerHTML = '<h2 class="titulo-seccion">Cargando...</h2>';

    fetch('api.php?popular=true')
      .then(res => res.json())
      .then(games => {
            resultsContainer.innerHTML = '';
            
            if (!games || games.length === 0) return;

            const title = document.createElement('h2');
            title.className = 'titulo-seccion';
            title.innerText = "Juegos Populares";
            resultsContainer.appendChild(title);

            games.forEach(game => {
                const card = document.createElement('div');
                card.classList.add('game-card');
                
             
                card.style.cursor = 'pointer';
                card.addEventListener('click', () => {
                    window.location.href = `juego.html?id=${game.id}`;
                });

                const imgUrl = game.cover_url || 'https://via.placeholder.com/264x374?text=No+Image';

                card.innerHTML = `
                    <img src="${imgUrl}" alt="${game.name}">
                    <div class="game-info">
                        <strong>${game.name}</strong><br>
                        ⭐ ${game.total_rating ? Math.round(game.total_rating) : 'N/A'}
                    </div>
                `;
                
                resultsContainer.appendChild(card);
            });
        })
      .catch(handleError);
}


function performSearch() {
    const term = searchInput.value;
    if (!term) return;

    resultsContainer.className = 'modo-lista';
    resultsContainer.innerHTML = '<h2 style="color: #FF00FF;">Buscando...</h2>';

    fetch('api.php?search=' + encodeURIComponent(term))
      .then(res => res.json())
      .then(games => {
            resultsContainer.innerHTML = `<h2 style="color: #FF00FF;">Resultados para "${term}"</h2>`;
            
            if (!games || games.length === 0) {
                resultsContainer.innerHTML += '<p style="color: white;">No se encontraron juegos.</p>';
                return;
            }

            games.forEach(game => {
                const row = document.createElement('div');
                row.classList.add('game-container');
                
                
                row.style.cursor = 'pointer';
                row.addEventListener('click', () => {
                    window.location.href = `juego.html?id=${game.id}`;
                });

                let imgHTML = game.cover_url ? `<img src="${game.cover_url}" style="float:left; margin-right:15px; width:90px;">` : '';
                
                row.innerHTML = `
                    ${imgHTML}
                    <h2 style="color: #FF00FF; margin-top:0;">${game.name}</h2>
                    <p style="color: white;">${game.summary || 'Sin descripción'}</p>
                    <div style="clear:both;"></div>
                `;
                resultsContainer.appendChild(row);
            });
        })
      .catch(handleError);
}

function handleError(e) {
    console.error(e);
    resultsContainer.innerHTML = '<h2 style="color:red">Error de conexión</h2>';
}