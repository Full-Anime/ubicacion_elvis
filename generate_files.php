<?php
// Script generate_files.php

// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'full_anime');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Consultas para obtener los datos
$result_title = $conn->query("SELECT id, titulo FROM titulo");
$result_titlePage = $conn->query("SELECT id, title FROM title");
$result_meta = $conn->query("SELECT id, description FROM meta_description"); 
$result_poster = $conn->query("SELECT id, poster_path FROM poster");
$result_estado = $conn->query("SELECT id, estado FROM estado");
$result_fecha = $conn->query("SELECT id, fecha FROM fecha");
$result_sinopsis = $conn->query("SELECT id, sinopsis FROM sinopsis");
$result_adaptado = $conn->query("SELECT id, adaptado FROM adaptado");
$result_audio = $conn->query("SELECT id, audio FROM audio");
$result_año = $conn->query("SELECT id, año FROM año");

$result_contraseña_rar = $conn->query("SELECT id, contraseña_rar FROM contraseña_rar");
$result_duracion = $conn->query("SELECT id, duracion FROM duracion");
$result_episodios = $conn->query("SELECT id, episodios FROM episodios");
$result_estudio = $conn->query("SELECT id, estudio FROM estudio");
$result_formato = $conn->query("SELECT id, formato FROM formato");
$result_peso = $conn->query("SELECT id, peso FROM peso");
$result_resolucion = $conn->query("SELECT id, resolucion FROM resolucion");
$result_servidores = $conn->query("SELECT id, servidores FROM servidores");
$result_titulo_original = $conn->query("SELECT id, titulo_original FROM titulo_original");
$result_generos = $conn->query("SELECT id, generos FROM generos");


// Verificar que todas las consultas se han ejecutado correctamente
if (!$result_title) {
    die("Error en la consulta 'titulo': " . $conn->error);
}
if (!$result_titlePage) {
    die("Error en la consulta 'title': " . $conn->error);
}
if (!$result_meta) {
    die("Error en la consulta 'meta_description': " . $conn->error);
}
if (!$result_poster) {
    die("Error en la consulta 'poster': " . $conn->error);
}
if (!$result_estado) {
    die("Error en la consulta 'estado': " . $conn->error);
}
if (!$result_fecha) {
    die("Error en la consulta 'fecha': " . $conn->error);
}
if (!$result_sinopsis) {
    die("Error en la consulta 'sinopsis': " . $conn->error);
}
if (!$result_adaptado) {
    die("Error en la consulta 'adap': " . $conn->error);
}
if (!$result_audio) {
    die("Error en la consulta 'audio': " . $conn->error);
}
if (!$result_año) {
    die("Error en la consulta 'año': " . $conn->error);
}

if (!$result_contraseña_rar) {
    die("Error en la consulta 'contras': " . $conn->error);
}
if (!$result_duracion) {
    die("Error en la consulta 'dur': " . $conn->error);
}
if (!$result_episodios) {
    die("Error en la consulta 'epis': " . $conn->error);
}
if (!$result_estudio) {
    die("Error en la consulta 'estu': " . $conn->error);
}
if (!$result_formato) {
    die("Error en la consulta 'formt': " . $conn->error);
}

if (!$result_peso) {
    die("Error en la consulta 'peso': " . $conn->error);
}

if (!$result_resolucion) {
    die("Error en la consulta 'resolu': " . $conn->error);
}
if (!$result_servidores) {
    die("Error en la consulta 'serv': " . $conn->error);
}

if (!$result_titulo_original) {
    die("Error en la consulta 'titulo_ori': " . $conn->error);
}

if (!$result_generos) {
    die("Error en la consulta 'gen': " . $conn->error);
}


// Crear un array para almacenar los datos
$data = [];
while ($row_title = $result_title->fetch_assoc()) {
    $id = $row_title['id'];
    $data[$id]['titulo'] = $row_title['titulo'];
}
while ($row_titlePage = $result_titlePage->fetch_assoc()) {
    $id = $row_titlePage['id'];
    $data[$id]['title'] = $row_titlePage['title'];
}

while ($row_meta = $result_meta->fetch_assoc()) {
    $id = $row_meta['id'];
    $data[$id]['description'] = $row_meta['description']; 
}

while ($row_poster = $result_poster->fetch_assoc()) {
    $id = $row_poster['id'];
    $data[$id]['poster_path'] = $row_poster['poster_path'];
}

while ($row_estado = $result_estado->fetch_assoc()) {
    $id = $row_estado['id'];
    $data[$id]['estado'] = $row_estado['estado'];
}

while ($row_fecha = $result_fecha->fetch_assoc()) {
    $id = $row_fecha['id'];
    $data[$id]['fecha'] = $row_fecha['fecha'];
}

while ($row_sinopsis = $result_sinopsis->fetch_assoc()) {
    $id = $row_sinopsis['id'];
    $data[$id]['sinopsis'] = $row_sinopsis['sinopsis'];
}
while ($row_adaptado = $result_adaptado->fetch_assoc()) {
    $id = $row_adaptado['id'];
    $data[$id]['adaptado'] = $row_adaptado['adaptado'];
}

while ($row_audio = $result_audio->fetch_assoc()) {
    $id = $row_audio['id'];
    $data[$id]['audio'] = $row_audio['audio'];
}

while ($row_año = $result_año->fetch_assoc()) {
    $id = $row_año['id'];
    $data[$id]['año'] = $row_año['año'];
}




while ($row_contraseña_rar = $result_contraseña_rar->fetch_assoc()) {
    $id = $row_contraseña_rar['id'];
    $data[$id]['contraseña_rar'] = $row_contraseña_rar['contraseña_rar'];
}

while ($row_duracion = $result_duracion->fetch_assoc()) {
    $id = $row_duracion['id'];
    $data[$id]['duracion'] = $row_duracion['duracion'];
}

while ($row_episodios = $result_episodios->fetch_assoc()) {
    $id = $row_episodios['id'];
    $data[$id]['episodios'] = $row_episodios['episodios'];
}

while ($row_estudio = $result_estudio->fetch_assoc()) {
    $id = $row_estudio['id'];
    $data[$id]['estudio'] = $row_estudio['estudio'];
}

while ($row_formato = $result_formato->fetch_assoc()) {
    $id = $row_formato['id'];
    $data[$id]['formato'] = $row_formato['formato'];
}


while ($row_peso = $result_peso->fetch_assoc()) {
    $id = $row_peso['id'];
    $data[$id]['peso'] = $row_peso['peso'];
}

while ($row_resolucion = $result_resolucion->fetch_assoc()) {
    $id = $row_resolucion['id'];
    $data[$id]['resolucion'] = $row_resolucion['resolucion'];
}

while ($row_servidores = $result_servidores->fetch_assoc()) {
    $id = $row_servidores['id'];
    $data[$id]['servidores'] = $row_servidores['servidores'];
}

while ($row_titulo_original = $result_titulo_original->fetch_assoc()) {
    $id = $row_titulo_original['id'];
    $data[$id]['titulo_original'] = $row_titulo_original['titulo_original'];
}

while ($row_generos = $result_generos->fetch_assoc()) {
    $id = $row_generos['id'];
    $data[$id]['generos'] = $row_generos['generos'];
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
    <title>{$info['title']}</title>
    <meta name="description" content="{$info['description']}">
	<meta name="robots" content="index, follow">
	<meta name="author" content="Levi Corrales">
	<link rel="icon" href="../../iconos_png/full anime icon 4.ico">
	<meta property="og:title" content="Full Anime">
	<meta property="og:descrption" content="En este sitio puedes descargar Animes en Español Latino, Japones/Subtitulado y Castellano">
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://fullmah.com/">
	<meta property="og:image" content="https://fullmah.com/anime/poster/poster_1.jpg">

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
                    <img src="../poster/{$info['poster_path']}" alt="{$info['titulo']}" title="{$info['titulo']}">
                </div>
                <div class="anime-container container-like" data-anime-id="{$id}">
                    <span id="like-count-{$id}"><?php echo isset(\$anime_likes[{$id}]) ? \$anime_likes[{$id}] : 0; ?></span>
                    <button class="like-button <?php echo isset(\$user_has_liked[{$id}]) && \$user_has_liked[{$id}] ? 'liked' : ''; ?>" data-anime-id="{$id}" id="like-button-{$id}">
                        <p>Me gusta</p>
                        <i class="fa-solid fa-thumbs-up"></i>
                    </button>
                </div>
                <div id="error-message"></div>
            </div>

            <div class="informacion-de-anime">
                <h2>{$info['titulo']}</h2>
                <p>Ultima actualizacion: {$info['fecha']}</p>
                <div class="{$info['estado']}"><b>Estado: </b> <b>{$info['estado']}</b></div>
                <p>
                    <b>Sinopsis:</b> {$info['sinopsis']}
                </p>
            </div>
        </div>
    </div>

	<div class="container-generos-animes">
	<div class="generos-animes">
			<p><b>Estudio:</b> {$info['estudio']}</p>

			<div class="generos-animes-info">
				{$info['generos']}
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
	<script src="../like_script_folder.js"></script>

	<a href="../error/error.php" class="href-error"></a>
	<a href="../../manga/index_manga.php" class="ruta-mangas"></a>
	<a href="../../hentai/index_hentai.php" class="ruta-hentai"></a>
   	<a href="../categorias/emision.php" class="ruta-en-emision"></a>
    <a href="../filtro/alfabetico.php" class="ruta-listado"></a>


    <div class="container-imagenes-anime">
  	<div class="container-imagenes-anime">
		<div id="imageModal" class="modal-vis">
		<span class="close">&times;</span>
		<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
		<div class="modal-content"> <!-- Este es el contenedor de la imagen -->
			<img id="modalImage" src="">
			<div id="caption"></div>
		</div>
		<a class="next" onclick="plusSlides(1)">&#10095;</a>
	</div>

   <div class="container-img-animes">
        <div class="item-img-animes">
            <img src="../imagenes/{$id}_1.jpg">
        </div>
        <div class="item-img-animes">
            <img src="../imagenes/{$id}_2.jpg">
        </div>
        <div class="item-img-animes">
            <img src="../imagenes/{$id}_3.jpg">
        </div>
        <div class="item-img-animes">
            <img src="../imagenes/{$id}_4.jpg">
        </div>
    </div>
</div>

<script src="../imagen.js"></script>

<div class="supremo">
	<main class="main">
    <div class="div-grid-h2">
        <h2>{$info['titulo']}</h2>
    </div>

    <div class="container-superior-temporadas">
        <div class="container-info-temporadas">
            <div class="info-temporada">
                <h3>Informacion:</h3>
                <div>
                    <p><b>Episodios:</b> {$info['episodios']}</p>
                    <p><b>Titulo original:</b> {$info['titulo_original']}</p>
                    <p><b>Año de emision:</b> {$info['año']}</p>
                    <p><b>Estudio:</b> {$info['estudio']}</p>
                    <p><b>Estado:</b> {$info['estado']}</p>
                    <p><b>Adaptado de:</b> {$info['adaptado']}</p>
                    <p><b>Duracion por capitulo:</b> {$info['duracion']}</p>
                    <p><b>Audio:</b> {$info['audio']}</p>
                    <p><b>Resolucion:</b> {$info['resolucion']}</p>
                    <p><b>Peso:</b> {$info['peso']}</p>
                    <p><b>Servidores de descarga:</b> {$info['servidores']}</p>
                    <p><b>Contraseña para descomprimir el archivo rar:</b> {$info['contraseña_rar']}</p>
                    <p><b>Formato:</b> {$info['formato']}</p>
        

                </div>
            </div>
        </div>
    </div>


    <!-- Sección para Español Latino -->
<div class="container-superior-select">
    <div class="container-select-idioma" id="select-latino">
        <div class="text-idioma">Español Latino</div>
        <div class="container-icono-idioma container-icono-idioma-lat">
            <i class="fa-solid fa-angle-down"></i>
        </div>
    </div>

    <div class="container-caps" id="container-caps-latino" hidden="">
        <!-- Calidad -->
        <div class="container-select-calidad">
            <button class="boton-hdl" id="button-hdl-lat">HD Ligero</button>
            <button class="boton-hd" id="button-hd-lat">HD-720p</button>
            <button class="boton-fhd" id="button-fhd-lat">Full HD-1080p</button>
        </div>

        <!-- Episodios HD Ligero -->
        <div class="container-cap caps-hdl" id="caps-hdl-lat" hidden="">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>

        <!-- Episodios HD -->
        <div class="container-cap caps-hd" hidden="" id="caps-hd-lat">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>

        <!-- Episodios Full HD -->
        <div class="container-cap caps-fhd" id="caps-fhd-lat" hidden="">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>
    </div>
</div>

<!-- Sección para Japonés -->
<div class="container-superior-select">
    <div class="container-select-idioma" id="select-japones">
        <div class="text-idioma">Japones | Subtitulado</div>
        <div class="container-icono-idioma container-icono-idioma-jap">
            <i class="fa-solid fa-angle-down"></i>
        </div>
    </div>

    <div class="container-caps" id="container-caps-japones" hidden="">
        <!-- Calidad -->
        <div class="container-select-calidad">
            <button class="boton-hdl" id="button-hdl-jap">HD Ligero</button>
            <button class="boton-hd" id="button-hd-jap">HD-720p</button>
            <button class="boton-fhd" id="button-fhd-jap">Full HD-1080p</button>
        </div>

        <!-- Episodios HD Ligero -->
        <div class="container-cap caps-hdl" id="caps-hdl-jap" hidden="">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <p>Nota: la contraseña Para descomprimir los archivos rar es:lorem</p>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>

        <!-- Episodios HD -->
        <div class="container-cap caps-hd" hidden="" id="caps-hd-jap">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <p>Nota: la contraseña Para descomprimir los archivos rar es:lorem</p>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>
    </div>
</div>

<!-- Sección para Castellano -->
<div class="container-superior-select">
    <div class="container-select-idioma" id="select-castellano">
        <div class="text-idioma">Castellano</div>
        <div class="container-icono-idioma container-icono-idioma-cas">
            <i class="fa-solid fa-angle-down"></i>
        </div>
    </div>

    <div class="container-caps" id="container-caps-castellano" hidden="">
        <!-- Calidad -->
        <div class="container-select-calidad">
            <button class="boton-hdl" id="button-hdl-cas">HD Ligero</button>
            <button class="boton-hd" id="button-hd-cas">HD-720p</button>
            <button class="boton-fhd" id="button-fhd-cas">Full HD-1080p</button>
        </div>

        <!-- Episodios HD Ligero -->
        <div class="container-cap caps-hdl" id="caps-hdl-cas" hidden="">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <p>Nota: la contraseña Para descomprimir los archivos rar es:lorem</p>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>

        <!-- Episodios HD -->
        <div class="container-cap caps-hd" hidden="" id="caps-hd-cas">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <p>Nota: la contraseña Para descomprimir los archivos rar es:lorem</p>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>

        <!-- Episodios Full HD -->
        <div class="container-cap caps-fhd" id="caps-fhd-cas" hidden="">
            <div class="info-cap">
                <h3>Episodios: 24/24</h3>
                <p>Nota: la contraseña Para descomprimir los archivos rar es:lorem</p>
                <button class="boton-descargar mediafire">Descargar Mediafire</button>
                <button class="boton-descargar mega">Descargar Mega</button>
                <button class="boton-descargar drive">Descargar Drive</button>
            </div>
        </div>
    </div>
</div>

</main>



<aside  class="aside">
	<div class="sub-aside">
		<div class="botones-aside aside-1">
				<button id="listado-de-animes">Listado completo de Animes</button>
				
			</div>
			
			<div class="imagen-aside">
				<img id="image_art" src="" alt="" title="">
			</div>
			<div class="boton-estrenos">
				<button id="titulo-aside"></button>
			</div>
			

		<div class="contenedor-grid-aside">
				
				
			<div class="grid-aside item-aside-1">
				<div class="item-grid column-1 serie-1">
					<img id="poster-aside-1" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#1</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-1">
					<div class="titulo-aside">
						<a id="ruta-aside-1" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-1"></p>
						<p id="año-aside-1"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-1"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-2">
				<div class="item-grid column-1 serie-2">
					<img id="poster-aside-2" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#2</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-2">
					<div class="titulo-aside">
						<a id="ruta-aside-2" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-2"></p>
						<p id="año-aside-2"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-2"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-3">
				<div class="item-grid column-1 serie-3">
					<img id="poster-aside-3" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#3</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-3">
					<div class="titulo-aside">
						<a id="ruta-aside-3" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-3"></p>
						<p id="año-aside-3"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-3"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-4">
				<div class="item-grid column-1 serie-4">
					<img id="poster-aside-4" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#4</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-4">
					<div class="titulo-aside">
						<a id="ruta-aside-4" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-4"></p>
						<p id="año-aside-4"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-4"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-5">
				<div class="item-grid column-1 serie-5">
					<img id="poster-aside-5" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#5</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-5">
					<div class="titulo-aside">
						<a id="ruta-aside-5" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-5"></p>
						<p id="año-aside-5"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-5"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-6">
				<div class="item-grid column-1 serie-6">
					<img id="poster-aside-6" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#6</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-6">
					<div class="titulo-aside">
						<a id="ruta-aside-6" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-6"></p>
						<p id="año-aside-6"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-6"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-7">
				<div class="item-grid column-1 serie-7">
					<img id="poster-aside-7" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#7</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-7">
					<div class="titulo-aside">
						<a id="ruta-aside-7" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-7"></p>
						<p id="año-aside-7"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-7"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-8">
				<div class="item-grid column-1 serie-8">
					<img id="poster-aside-8" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#8</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-8">
					<div class="titulo-aside">
						<a id="ruta-aside-8" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-8"></p>
						<p id="año-aside-8"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-8"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-9">
				<div class="item-grid column-1 serie-9">
					<img id="poster-aside-9" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">#9</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-9">
					<div class="titulo-aside">
						<a id="ruta-aside-9" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-9"></p>
						<p id="año-aside-9"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-9"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-10">
				<div class="item-grid column-1 serie-10">
					<img id="poster-aside-10" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">10</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-10">
					<div class="titulo-aside">
						<a id="ruta-aside-10" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-10"></p>
						<p id="año-aside-10"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-10"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-11">
				<div class="item-grid column-1 serie-11">
					<img id="poster-aside-11" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">11</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-11">
					<div class="titulo-aside">
						<a id="ruta-aside-11" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-11"></p>
						<p id="año-aside-11"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-11"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-12">
				<div class="item-grid column-1 serie-12">
					<img id="poster-aside-12" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">12</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-12">
					<div class="titulo-aside">
						<a id="ruta-aside-12" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-12"></p>
						<p id="año-aside-12"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-12"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-13">
				<div class="item-grid column-1 serie-13">
					<img id="poster-aside-13" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">13</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-13">
					<div class="titulo-aside">
						<a id="ruta-aside-13" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-13"></p>
						<p id="año-aside-13"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-13"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-14">
				<div class="item-grid column-1 serie-14">
					<img id="poster-aside-14" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">14</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-14">
					<div class="titulo-aside">
						<a id="ruta-aside-14" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-14"></p>
						<p id="año-aside-14"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-14"></b></div>
				</div>
			</div>

			<div class="grid-aside item-aside-15">
				<div class="item-grid column-1 serie-15">
					<img id="poster-aside-15" src="" alt="">
					<div class="div-posicion">
						<b class="posicion">15</b>
					</div>
				</div>

				<div class="item-grid column-2 serie-15">
					<div class="titulo-aside">
						<a id="ruta-aside-15" href=""></a>
					</div>
					<div class="informacion-2">
						<p id="cap-aside-15"></p>
						<p id="año-aside-15"></p>
						
					</div>
					<div><b class="calidad-grid" id="calidad-aside-15"></b></div>
				</div>
			</div>

			
				


			
			
		</div>

		<div class="aside-responsive">
			<div class="titulo-aside-responsive">
				<h3 id="title-aside-responsive"></h3>
				<button id="boton-ver-todo-aside-e">VER TODO</button>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-1">
				<img id="img-asideR-1" src="" alt="">
				<h4 id="titulo-asideR-1"></h4>
				<p id="parrafo-asideR-1"></p>
				<div class="boton-AR" id="boton-AR-1"></div>
				<div class="sombra-AR"></div>
			</div>

			<div class="item-aside-responsive serie-aside-responsive-2">
				<img id="img-asideR-2" src="" alt="">
				<h4 id="titulo-asideR-2"></h4>
				<p id="parrafo-asideR-2"></p>
				<div class="boton-AR" id="boton-AR-2"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-3">
				<img id="img-asideR-3" src="" alt="">
				<h4 id="titulo-asideR-3"></h4>
				<p id="parrafo-asideR-3"></p>
				<div class="boton-AR" id="boton-AR-3"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-4">
				<img id="img-asideR-4" src="" alt="">
				<h4 id="titulo-asideR-4"></h4>
				<p id="parrafo-asideR-4"></p>
				<div class="boton-AR" id="boton-AR-4"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-5">
				<img id="img-asideR-5" src="" alt="">
				<h4 id="titulo-asideR-5"></h4>
				<p id="parrafo-asideR-5"></p>
				<div class="boton-AR" id="boton-AR-5"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-6">
				<img id="img-asideR-6" src="" alt="">
				<h4 id="titulo-asideR-6"></h4>
				<p id="parrafo-asideR-6"></p>
				<div class="boton-AR" id="boton-AR-6"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-7">
				<img id="img-asideR-7" src="" alt="">
				<h4 id="titulo-asideR-7"></h4>
				<p id="parrafo-asideR-7"></p>
				<div class="boton-AR" id="boton-AR-7"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-8">
				<img id="img-asideR-8" src="" alt="">
				<h4 id="titulo-asideR-8"></h4>
				<p id="parrafo-asideR-8"></p>
				<div class="boton-AR" id="boton-AR-8"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-9">
				<img id="img-asideR-9" src="" alt="">
				<h4 id="titulo-asideR-9"></h4>
				<p id="parrafo-asideR-9"></p>
				<div class="boton-AR" id="boton-AR-9"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-10">
				<img id="img-asideR-10" src="" alt="">
				<h4 id="titulo-asideR-10"></h4>
				<p id="parrafo-asideR-10"></p>
				<div class="boton-AR" id="boton-AR-10"></div>
				<div class="sombra-AR"></div>
			</div>

			<div class="item-aside-responsive serie-aside-responsive-11">
				<img id="img-asideR-11" src="" alt="">
				<h4 id="titulo-asideR-11"></h4>
				<p id="parrafo-asideR-11"></p>
				<div class="boton-AR" id="boton-AR-11"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-12">
				<img id="img-asideR-12" src="" alt="">
				<h4 id="titulo-asideR-12"></h4>
				<p id="parrafo-asideR-12"></p>
				<div class="boton-AR" id="boton-AR-12"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-13">
				<img id="img-asideR-13" src="" alt="">
				<h4 id="titulo-asideR-13"></h4>
				<p id="parrafo-asideR-13"></p>
				<div class="boton-AR" id="boton-AR-13"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-14">
				<img id="img-asideR-14" src="" alt="">
				<h4 id="titulo-asideR-14"></h4>
				<p id="parrafo-asideR-14"></p>
				<div class="boton-AR" id="boton-AR-14"></div>
				<div class="sombra-AR"></div>
			</div>
			
			<div class="item-aside-responsive serie-aside-responsive-15">
				<img id="img-asideR-15" src="" alt="">
				<h4 id="titulo-asideR-15"></h4>
				<p id="parrafo-asideR-15"></p>
				<div></div><div class="boton-AR" id="boton-AR-15"></div>
				<div class="sombra-AR"></div>
			</div>
			
		</div>
	</div>
</aside>
</div>


<footer class="footer">
</footer>
    <script src="../animes_eventos.js"></script>
    <script src="../aside.js"></script>
	<script src="../footer_folders.js"></script>

</body>
</html>
EOD;

  // Crear el archivo
  $file_path = "Full/anime/animes/anime_{$id}.php";
  file_put_contents($file_path, $template);
}

$conn->close();
?>



