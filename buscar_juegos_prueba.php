/* 
Aclaro que este script no se usa en el proyecto realmente. Fue solo un paso intermedio para verificar que las credenciales y la lógica de cURL funcionaban antes de complicarlo
Digamos que fue una prueba para ver  si se estaban haciendo consultas a la API. Pero pues igual lo dejo en el proyecto, no afecta a nada

*/

<?php

$clientID = "7g5gkmdc9ztj55wp6z6pynunx2ztt7"; 
$accessToken = "7ic867hndtzt026ihy7pth4aal16zy"; 

// === 1. DEFINIR LA CONSULTA DE APICALYPSE ===
// Esta es la "pregunta" que va en el CUERPO (Body) como texto sin formato.
$apiQuery = '
    fields name, summary, total_rating;
    search "The Witcher 3";
    limit 3;
';

// === 2. INICIALIZAR cURL ===
// cURL es la herramienta de PHP para hacer solicitudes a otras URL (APIs).
$ch = curl_init();  

// === 3. CONFIGURAR LAS OPCIONES DE cURL ===
// Se configuran los 4 componentes de la solicitud (Sección 2).

// 3a. El Endpoint (URL)
curl_setopt($ch, CURLOPT_URL, "https://api.igdb.com/v4/games");

// 3b. El Método (POST) y el Cuerpo (Body)
curl_setopt($ch, CURLOPT_POST, 1); // Se especifica que es una solicitud POST.
// IMPORTANTE: CURLOPT_POSTFIELDS contiene la cadena de APICalypse.[10, 16]
curl_setopt($ch, CURLOPT_POSTFIELDS, $apiQuery);

// 3c. Las Cabeceras (Headers)
// Se envían las credenciales como un array de cabeceras.[8]
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Client-ID: '. $clientID,
    'Authorization: Bearer '. $accessToken,
    'Content-Type: text/plain' // Se indica que el cuerpo es texto sin formato.[16]
));

// 3d. Opción para devolver el resultado como un string
// En lugar de imprimirlo directamente, se guarda en la variable $response.
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// === 4. EJECUTAR LA SOLICITUD ===
// PHP contacta a la API de IGDB y espera la respuesta.
$response = curl_exec($ch);


// === 5. MANEJAR ERRORES (Básico) ===
// Si cURL no pudo conectarse, se mostrará un error.
if (curl_errno($ch)) {
    echo 'Error de cURL: '. curl_error($ch);
}








// === 6. CERRAR LA CONEXIÓN ===
// Se limpia la sesión de cURL.
curl_close($ch);


/*
// === 7. MOSTRAR LA RESPUESTA ===
// $response contiene la respuesta de la API como un string JSON.
echo "Respuesta cruda de la API de IGDB:\n";
echo $response;
*/



// === 7. PROCESAR LA RESPUESTA JSON ===
// Convertir el string de respuesta JSON en un array asociativo de PHP.
// El 'true' es importante; convierte los objetos JSON en arrays asociativos de PHP.[21]
$gamesArray = json_decode($response, true); 

// Verificar si la decodificación fue exitosa
if (json_last_error() === JSON_ERROR_NONE) {
    
    if (empty($gamesArray)) {
        echo "No se encontraron juegos con ese criterio.";
    } else {
        echo "¡Éxito! Se encontraron ". count($gamesArray). " juegos.\n\n";
        
        // Iterar sobre cada juego devuelto en el array
        foreach ($gamesArray as $game) {
            echo "----------------------------------------\n";
            // Se accede a los datos usando la sintaxis de array de PHP
            echo "Nombre del Juego: ". (isset($game['name'])? $game['name'] : 'N/A'). "\n";
            // Construir la URL de la carátula
             $imageUrl = 'No disponible';
            if (isset($game['cover']) && isset($game['cover']['image_id'])) {
                $imageId = $game['cover']['image_id'];
                // Se usa el tamaño 'cover_big' como ejemplo 
                $imageUrl = "https://images.igdb.com/igdb/image/upload/t_cover_big/". $imageId. ".jpg";
            }
            echo "URL de la Carátula: ". $imageUrl. "\n";
            echo "----------------------------------------\n\n";
        }
    }
    
} else {
    echo "Error al decodificar la respuesta JSON.\n";
    echo "Respuesta cruda recibida: ". $response;
}




?>