<?php
// Script generate_files.php

// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'full_anime');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Consultas para obtener los datos
$result_sup_titulo = $conn->query("SELECT id, sup_titulo FROM sup_titulo");
$result_sup_title = $conn->query("SELECT id, sup_title FROM sup_title");
$result_sup_generos = $conn->query("SELECT id, sup_generos FROM sup_generos");
$result_sup_description = $conn->query("SELECT id, sup_description FROM sup_description"); 
$result_sup_poster = $conn->query("SELECT id, sup_poster FROM sup_poster");
$result_sup_estado = $conn->query("SELECT id, sup_estado FROM sup_estado");
$result_sup_fecha = $conn->query("SELECT id, sup_fecha FROM sup_fecha");
$result_sup_sinopsis = $conn->query("SELECT id, sup_sinopsis FROM sup_sinopsis");

$result_sup_estudio = $conn->query("SELECT id, sup_estudio FROM sup_estudio");
$result_sup_estado = $conn->query("SELECT id, sup_estado FROM sup_estado");


// Verificar que todas las consultas se han ejecutado correctamente
if (!$result_sup_titulo) {
    die("Error en la consulta 'titulo': " . $conn->error);
}
if (!$result_sup_title) {
    die("Error en la consulta 'title': " . $conn->error);
}
if (!$result_sup_generos) {
    die("Error en la consulta 'genro': " . $conn->error);
}
if (!$result_sup_description) {
    die("Error en la consulta 'meta_description': " . $conn->error);
}
if (!$result_sup_poster) {
    die("Error en la consulta 'poster': " . $conn->error);
}
if (!$result_sup_estado) {
    die("Error en la consulta 'estado': " . $conn->error);
}
if (!$result_sup_fecha) {
    die("Error en la consulta 'fecha': " . $conn->error);
}
if (!$result_sup_sinopsis) {
    die("Error en la consulta 'sinopsis': " . $conn->error);
}

if (!$result_sup_estudio) {
    die("Error en la consulta 'estu': " . $conn->error);
}
if (!$result_sup_estado) {
    die("Error en la consulta 'estu': " . $conn->error);
}
// Crear un array para almacenar los datos
$data = [];
while ($row_sup_titulo = $result_sup_titulo->fetch_assoc()) {
    $id = $row_sup_titulo['id'];
    $data[$id]['sup_titulo'] = $row_sup_titulo['sup_titulo'];
}
while ($row_sup_title = $result_sup_title->fetch_assoc()) {
    $id = $row_sup_title['id'];
    $data[$id]['sup_title'] = $row_sup_title['sup_title'];
}

while ($row_sup_generos = $result_sup_generos->fetch_assoc()) {
    $id = $row_sup_generos['id'];
    $data[$id]['sup_generos'] = $row_sup_generos['sup_generos'];
}


while ($row_sup_description = $result_sup_description->fetch_assoc()) {
    $id = $row_sup_description['id'];
    $data[$id]['sup_description'] = $row_sup_description['sup_description']; 
}

while ($row_sup_poster = $result_sup_poster->fetch_assoc()) {
    $id = $row_sup_poster['id'];
    $data[$id]['sup_poster'] = $row_sup_poster['sup_poster'];
}

while ($row_sup_estado = $result_sup_estado->fetch_assoc()) {
    $id = $row_sup_estado['id'];
    $data[$id]['sup_estado'] = $row_sup_estado['sup_estado'];
}

while ($row_sup_fecha = $result_sup_fecha->fetch_assoc()) {
    $id = $row_sup_fecha['id'];
    $data[$id]['sup_fecha'] = $row_sup_fecha['sup_fecha'];
}

while ($row_sup_sinopsis = $result_sup_sinopsis->fetch_assoc()) {
    $id = $row_sup_sinopsis['id'];
    $data[$id]['sup_sinopsis'] = $row_sup_sinopsis['sup_sinopsis'];
}

while ($row_sup_estudio = $result_sup_estudio->fetch_assoc()) {
    $id = $row_sup_estudio['id'];
    $data[$id]['sup_estudio'] = $row_sup_estudio['sup_estudio'];
}

while ($row_sup_estado = $result_sup_estado->fetch_assoc()) {
    $id = $row_sup_estado['id'];
    $data[$id]['sup_estado'] = $row_sup_estado['sup_estado'];
}



// Generar archivos para cada anime
foreach ($data as $id => $info) {
    // Definir la plantilla
    $template = <<<EOD
<?php
session_start();
include '../../config.php';
include '../get_likes.php';

// Obtener el total de likes para cada anime
\$anime_likes = getAnimeLikes(\$conn);

// Cerrar la conexión a la base de datos
\$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-DX8LLFNSW5"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'G-DX8LLFNSW5');
	</script>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="index, follow">
	<meta name="author" content="Levi Corrales">
	<link rel="icon" href="../../iconos_png/full anime icon 4.ico">
	<meta property="og:title" content="Full Anime">
	<meta property="og:descrption" content="En este sitio puedes descargar Animes en Español Latino, Japones/Subtitulado y Castellano">
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://fullmah.com/">
	<meta property="og:image" content="https://fullmah.com/anime/poster/poster_1.jpg">
    <title>{$info['sup_title']}</title>
    <meta name="description" content="{$info['sup_description']}">
    <link rel="stylesheet" type="text/css" href="../barra_navegacion_footer.css">
	<link rel="stylesheet" type="text/css" href="../aside.css">
	<link rel="stylesheet" type="text/css" href="../estilo_animes.css">
	<link rel="stylesheet" type="text/css" href="../normalize.css">
	<link rel="stylesheet" type="text/css" href="../../icons/css/iconset.css">
	<link rel="stylesheet" type="text/css" href="../../icons2/css/fontello.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Caveat:wght@500&family=Dancing+Script&family=Indie+Flower&family=Josefin+Sans:ital,wght@0,100;1,300;1,700&family=Lilita+One&family=Lobster&family=Luckiest+Guy&family=Pacifico&family=Permanent+Marker&family=Satisfy&family=Space+Grotesk&family=Titan+One&display=swap" rel="stylesheet">
    <script src="../../script.js" defer></script>
</head>
<body class="body">
    <div class="barra-de-navegacion">
		<div class="logo">
			
		</div>

		<div class="opciones-de-barra">
			

				
		</div>

					
						

		<div class="input">
			<a class="search-link" href=""></a>
			<input type="texto" name="input-buscador" placeholder="Buscar..." class="input-buscador">

						
			<ul class="lista-de-series">
				<div class="item-ul">
				
				
				
					
							
				</div>
			</ul>
						
						
			<div class="boton-buscar">
				<button class="buscador"><i class="fas fa-search"></i></button>
				
			</div>
						
					
		</div>

		<div class="login-container">
			
		</div>

	




	</div>

	<div class="contenedor-form"></div>
	<script src="../../login_form_folder.js"></script>	
	



		<div class="ventanas">
			
			

		</div>




	<div class="barra-de-navegacion-responsive">
			<div class="input input-responsive">
					<a class="search-link-responsive" href=""></a>
					<input type="texto" placeholder="Buscar..." class="input-buscador-responsive">

					<ul class="lista-de-series-responsive">
						<div class="item-ul-responsive">
				

					
						</div>
					</ul>

					<div class="icono-x-input"><i class="fa-solid fa-xmark"></i></div>
			</div>
	
		


		</div>

		<div class="modal-oscuro" hidden=""></div>
		<div class="modal" hidden=""></div>
		<div class="modal-secciones" hidden=""></div>
        
	
	<!-- BARRA DE NAVEGACION M/D -->
    </div>

    <div class="container-informacion">
        <div class="informacion">
            <div class="container-foto-poster">
                <div class="foto-poster">
                    <img src="../poster/{$info['sup_poster']}" alt="{$info['sup_titulo']}" title="{$info['sup_titulo']}">
                </div>
                
              
            </div>

            <div class="informacion-de-anime">
                <h2>{$info['sup_titulo']}</h2>
                <p>{$info['sup_fecha']}</p>
                <div class="{$info['sup_estado']}"><b>Estado: </b> <b>{$info['sup_estado']}</b></div>
                <p>
                    <b>Sinopsis:</b> {$info['sup_sinopsis']}
                </p>
            </div>
        </div>
    </div>

       <div class="container-generos-animes">
	<div class="generos-animes">
			<p><b>Estudio:</b> {$info['sup_estudio']}</p>

			<div class="generos-animes-info">
				{$info['sup_generos']}
			</div>

		</div>

		<div class="container-compartir">
				<div>Compartir</div>
				<a class="compartir-facebook" href="https://www.facebook.com/sharer/sharer.php?u=https://tu-sitio-web.com" target="_blank">
				<p>Facebook</p><i class="fa-brands fa-facebook"></i>
				</a>

				<a class="compartir-twitter" href="https://twitter.com/intent/tweet?url=https://tu-sitio-web.com&text=Texto%20a%20compartir" target="_blank">
				<p>Twitter</p><i class="fa-brands fa-twitter"></i>
				</a>

				<a class="compartir-telegram" href="https://t.me/share/url?url=https://tu-sitio-web.com&text=Texto%20a%20compartir" target="_blank">
				<p>Telegram</p><i class="fa-brands fa-telegram"></i>
				</a>

				<a class="compartir-whatsapp" href="https://api.whatsapp.com/send?text=Texto%20a%20compartir%20https://tu-sitio-web.com" target="_blank">
				<p>Whatsapp</p><i class="fa-brands fa-whatsapp"></i>
				</a>
			</div>
	</div>


    <script src="../bar_nav_rutas_folder.js"></script>	
	<script src="../bar_nav.js"></script>
    <script src="../bar_nav_eventos.js"></script>


   <a href="../error/error.php" class="href-error"></a>
	<a href="../../manga/index_manga.php" class="ruta-mangas"></a>
	<a href="../../hentai/index_hentai.php" class="ruta-hentai"></a>
   	<a href="../categorias/emision.php" class="ruta-en-emision"></a>
    <a href="../filtro/alfabetico.php" class="ruta-listado"></a>


    

<div class="supremo">
	<main class="main-temp">
    <div class="contenedor-temporadas-sup">
			
	</div>

</main>




</div>


<footer class="footer">
</footer>
	<script src="../footer_folders.js"></script>

</body>
</html>
EOD;

  // Crear el archivo
  $file_path = "Full/anime/animes/sup_anime_{$id}.php";
  file_put_contents($file_path, $template);
}

$conn->close();
?>










