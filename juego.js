/* 
window.location.search obtiene el ?id=123 de la URL
URLSearchParams es para leer parametros de URL
el get('id') extrae unicamente el valor del id sin el  '?id'
*/
const urlParams = new URLSearchParams(window.location.search);
const gameId = urlParams.get('id');



let selectedRating = 0; //Guarda cuantas estrellas 



document.addEventListener('DOMContentLoaded', () => {console.log('ID del juego:', gameId); 
    
    //En caso de que no haya id que coincida, muestra este error.
    if (!gameId) {
        document.getElementById('gameTitle').innerText = 'Juego no encontrado';
        return;
    }
    
    loadGameDetails(); //La función que pide los datos del juego a nuestro app.php
    setupRatingStars(); //La interacción de estrellas
});


function loadGameDetails() {
    console.log('Cargando detalles del juego ID:', gameId);
    
    fetch(`api.php?gameId=${gameId}`) //El fetch hace peticiones a un servidor, en este caso, al nuestro, que actua como proxy con la API
        .then(res => { console.log('Respuesta recibida:', res);
            return res.json();// Convierte la respuesta HTTP a JSON
        })
        .then(data => {
            console.log('Datos recibidos:', data);
            
            // Mensaje de error si es que no recibe ninguna respuesta del servidor
            if (!data || data.length === 0) {
                document.getElementById('gameTitle').innerText = 'Juego no encontrado';
                document.getElementById('gameSummary').innerText = 'No se pudo cargar la información del juego.';
                return;
            }
            
            
            const game = data[0]; //La api devuelve un arreglo y toma el primer elemento
            
            // Actualizar título
            document.getElementById('gameTitle').innerText = game.name || 'Sin título';
            
            // Actualizar portada
            const coverUrl = game.cover_url || 'https://via.placeholder.com/264x374?text=Sin+Imagen';
            const coverElement = document.getElementById('gameCover');
            if (coverElement) {
                coverElement.src = coverUrl;
                coverElement.alt = game.name || 'Portada del juego';
            }
            
            // Actualizar meta información
            let metaText = '';
            if (game.first_release_date) {
                const releaseYear = new Date(game.first_release_date * 1000).getFullYear();
                metaText += `Lanzamiento: ${releaseYear}`;
            }
            if (game.genres && game.genres.length > 0) {
                const genreNames = game.genres.map(g => g.name).join(', ');
                metaText += metaText ? ` | Géneros: ${genreNames}` : `Géneros: ${genreNames}`;
            }
            const metaElement = document.getElementById('gameMeta');
            if (metaElement) {
                metaElement.innerText = metaText || 'Información no disponible';
            }
            
            // Actualizar calificación
            const ratingElement = document.getElementById('ratingScore');
            if (ratingElement) {
                const rating = game.total_rating ? Math.round(game.total_rating) : 'N/A';
                ratingElement.innerText = rating;
                
                // Actualizar estrellas según la calificación
                if (game.total_rating) {
                    const stars = Math.round(game.total_rating / 20); // Convertir 0-100 a 0-5
                    updateStarDisplay(stars);
                }
            }
            
            // Actualizar sinopsis
            const summaryElement = document.getElementById('gameSummary');
            if (summaryElement) {
                const summary = game.summary || 'No hay descripción disponible para este juego.';
                summaryElement.innerText = summary;
            }
        })
        .catch(err => {
            console.error('Error al cargar el juego:', err);
            document.getElementById('gameTitle').innerText = 'Error al cargar el juego';
            document.getElementById('gameSummary').innerText = 'Ocurrió un error al intentar cargar la información. Verifica la consola para más detalles.';
        });
}

function updateStarDisplay(stars) {
    const starsContainer = document.getElementById('ratingStars');
    if (!starsContainer) return;
    
    let starsHTML = '';
    for (let i = 1; i <= 5; i++) {
        starsHTML += i <= stars ? '★' : '☆';
    }
    starsContainer.innerText = starsHTML;
}

function setupRatingStars() {
    const stars = document.querySelectorAll('.star');
    
    stars.forEach(star => {
        star.addEventListener('click', () => {
            selectedRating = parseInt(star.dataset.rating);
            updateUserRating(selectedRating);
        });
        
        star.addEventListener('mouseenter', () => {
            const rating = parseInt(star.dataset.rating);
            highlightStars(rating);
        });
    });
    
    const ratingContainer = document.getElementById('userRating');
    if (ratingContainer) {
        ratingContainer.addEventListener('mouseleave', () => {
            highlightStars(selectedRating);
        });
    }
}

function highlightStars(rating) {
    const stars = document.querySelectorAll('.star');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
}

function updateUserRating(rating) {
    highlightStars(rating);
}

function submitRating() {
    if (selectedRating === 0) {
        alert('Por favor selecciona una calificación');
        return;
    }
    
    console.log(`Calificación enviada: ${selectedRating} estrellas para el juego ${gameId}`);
    alert(`Gracias por tu calificación de ${selectedRating} estrellas`);
    
}