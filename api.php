<?php
/* 
Este Script es el que conecta con la API IGDB
*/

/* 
Para trabajar con la API se necesitaba tener un $ClientID y un $Client Secret$, ya que la API no permite hacer las consultas a 
su base de datos directamente desde JavaScript por motivos de seguridad. Es por eso que IGDB obliga a mantener el $Client Secret$
en un servidor donde ningún usuario pueda verlo.
*/

/* 
Hay una política de seguridad del navegador llamada CORS (Cross-Origin Resource Sharing) que prohibe que un script que se ejecuta en mi 
sitio haga una solitcitud a un dominio completamente diferente (al de IGDB) a menos que el dominio de explicitamente permiso. IGDB 
por seguridad no da ese permiso. Es por eso que este archivo PHP actua como intermediario/proxy. 

1. Entonces, app.js, no hace directamente las peticiones a IGDB, si no que hace la petición a mi propio servidor, a api.php?search=...

2. api.php recibe la petición de app.js. Al api.php ser un servidor no tiene restricciones CORS, entonces realiza la petición real a IGDB 
con mi $Client ID$ y $Access Token$

3. IGDB le responde a api.php con los datos solicitados, api.php toma las respuestas y se las devuelve a app.js
*/



// Esto le dice al navegador que la respuesta es JSON.
header('Content-Type: application/json');

$clientID = "7g5gkmdc9ztj55wp6z6pynunx2ztt7"; 
$accessToken = "7ic867hndtzt026ihy7pth4aal16zy";
$apiQuery = '';
if (isset($_GET['popular']) && $_GET['popular'] == 'true') {
    // Pedimos juegos con buen rating, ordenados por rating
    $apiQuery = '
        fields name, summary, cover.image_id, total_rating;
        where total_rating!= null & total_rating > 0;
        sort total_rating desc;
        limit 100;
    ';
}

else if (isset($_GET['search'])) {
    $searchTerm = htmlspecialchars($_GET['search']);
    // Pedimos juegos que coincidan con el nombre
    $apiQuery = '
        fields name, summary, cover.image_id, total_rating;
        search "'. addslashes($searchTerm). '";
        limit 10;
    ';
}

else if (isset($_GET['gameId'])) {
    $gameId = intval($_GET['gameId']);
    $apiQuery = '
        fields id, name, summary, cover.image_id, total_rating, first_release_date, genres.name, platforms.name;
        where id = '. $gameId. ';
    ';
}

else {
    $apiQuery = '
        fields name, summary, cover.image_id, total_rating;
        search "Cyberpunk 2077";
        limit 5;
    ';
}


/*
// Se obtiene el parámetro 'search' de la URL (p.ej., api.php?search=zelda)
// Se usa htmlspecialchars para una seguridad básica contra ataques XSS.
$searchTerm = isset($_GET['search'])? htmlspecialchars($_GET['search']) : 'Cyberpunk 2077';



//los elementos que contendrá consulta de APIcalypse: Nombre, sinopsis, portada, calificación. El search es para que buscar juegos que coincidan con el termino ingresado


$apiQuery = '
    fields name, summary, cover.image_id, total_rating;
    search "'. addslashes($searchTerm). '";
    limit 5;
';
*/




// Ejecuta la solicitud cURL
$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, "https://api.igdb.com/v4/games"); // La dirección a la que irá a buscar los juegos
curl_setopt($ch, CURLOPT_POST, 1); //Indica que entregue datos POST
curl_setopt($ch, CURLOPT_POSTFIELDS, $apiQuery); // Este es por así decirlo el "paquete" que va a entregar. Es el cuerpo de la solicitud y contiene los datos solicitados en $apiQuery

// Para que "dejen entrar" mi petición, es por eso que contiene mis datos de acceso (client ID y acces token)
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Client-ID: '. $clientID,
    'Authorization: Bearer '. $accessToken,
    'Content-Type: text/plain'
));


curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // CURLOPT_RETURNTRANSFER es para que traiga de vuelta la respuesta y PHP pueda guardarla en una variable
$response = curl_exec($ch); //El script espera la respuesta y lo guarda en esa variable.

 
// En caso de error, devolver un JSON de error
if (curl_errno($ch)) {
    echo json_encode();
    curl_close($ch);
    exit;
}

curl_close($ch); //Termina la solicitud cURL



// Procesa la respuesta para este punto es solo un string de JSON, el decode conviierte eso en un array de PHP
$gamesArray = json_decode($response, true);


$processedGames = []; // Se crea el array para guadar los juegos que se van a procesar.


if ($gamesArray && json_last_error() === JSON_ERROR_NONE) {
    foreach ($gamesArray as $game) { //Revisa cada juego que dio la API
        $newGame = $game; // Copiar el juego
        
        // Añadir la URL de la carátula construida
        if (isset($game['cover']) && isset($game['cover']['image_id'])) { //IGDB no da la caratula, solo una ID DE imágen
            $newGame['cover_url'] = "https://images.igdb.com/igdb/image/upload/t_cover_big/". $game['cover']['image_id']. ".jpg"; //Aquí se construye la URL de la caratula
        }
        
        $processedGames []= $newGame; //Meter el juego (ya modificado con la cover_url) en $processedGames".
    }
}


echo json_encode($processedGames); //Devolver el array de juegos procesados como JSON al frontend
 
?>