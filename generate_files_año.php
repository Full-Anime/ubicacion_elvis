<?php
// Script generate_files.php

// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'full_anime');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Consulta para obtener los datos
$result_año_categorias = $conn->query("SELECT id, año_categorias FROM año_categorias");

// Verificar que la consulta se ha ejecutado correctamente
if (!$result_año_categorias) {
    die("Error en la consulta 'año_categorias': " . $conn->error);
}

// Crear un array para almacenar los datos
$data = [];
while ($row_año_categorias = $result_año_categorias->fetch_assoc()) {
    $id = $row_año_categorias['id'];
    $data[$id]['año_categorias'] = $row_año_categorias['año_categorias'];
}

// Generar archivos para cada categoría
foreach ($data as $id => $info) {
    // Definir la plantilla
    $template = <<<EOD
<?php
session_start();
session_start();
include '../../config.php';
include '../get_likes.php';




\$itemsDataAccion = [
    ['i' => 1, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 1', 'l' => 1],
    ['i' => 2, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 2', 'l' => 1],
    ['i' => 3, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 3', 'l' => 1],
    ['i' => 4, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 5, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 6, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 7, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 8, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 9, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 10, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 11, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 12, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 13, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 14, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 15, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 16, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 17, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 18, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 19, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 20, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 21, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 22, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 23, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 24, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 25, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 26, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 27, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 28, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 29, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 30, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 31, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 32, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 33, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 34, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 35, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 36, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 37, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 38, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 39, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 40, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 41, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 42, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 43, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 44, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 45, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 46, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    ['i' => 47, 'imgSrc' => '', 'href' => '', 'temporada' => 'Temporada 4', 'l' => 1],
    
    // ... más elementos si es necesario ...
];


// Obtener el total de likes para cada anime
\$anime_likes = getAnimeLikes(\$conn);

// Cerrar la conexión a la base de datos
\$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
	<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DX8LLFNSW5"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-DX8LLFNSW5');
</script>

	<meta charset="utf-8">
	<meta name="description" content="Descargar Animes de el {$info['año_categorias']} en Español Latino FACI y RAPIDO, en HD Y Full HD Por Mediafire, Google Drive y Mega">
	<meta name="robots" content="index, follow">
	<meta name="author" content="Levi Corrales">
	<link rel="icon" href="../../iconos_png/full anime icon 4.ico">
	<meta property="og:title" content="Full Anime">
	<meta property="og:descrption" content="En este sitio puedes descargar Animes en Español Latino gratis">
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://fullmah.com/">
	<meta property="og:image" content="https://full.com/anime/poster/poster_1.jpg">
	
	
	<title>Full Anime | Categoria | {$info['año_categorias']}</title>
	<link rel="stylesheet" type="text/css" href="../barra_navegacion_footer.css">
	<link rel="stylesheet" type="text/css" href="../estilo_categorias.css">
	<link rel="stylesheet" type="text/css" href="../normalize.css">
	<link rel="stylesheet" type="text/css" href="../../icons/css/iconset.css">
	<link rel="stylesheet" type="text/css" href="../../icons2/css/fontello.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
	
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Caveat:wght@500&family=Dancing+Script&family=Indie+Flower&family=Josefin+Sans:ital,wght@0,100;1,300;1,700&family=Lilita+One&family=Lobster&family=Luckiest+Guy&family=Pacifico&family=Permanent+Marker&family=Satisfy&family=Space+Grotesk&family=Titan+One&display=swap" rel="stylesheet">
	
	<link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Bangers&family=Berkshire+Swash&family=Bungee+Inline&family=Carter+One&family=Creepster&family=Fredericka+the+Great&family=Fugaz+One&family=Great+Vibes&family=Kaushan+Script&family=Kenia&family=Monoton&family=Sacramento&family=Tangerine&family=Tourney:ital,wght@1,100&display=swap" rel="stylesheet">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<style>
		#año-{$info['año_categorias']}{
			font-weight: bold;
		color: #ffa500;
		}

		#año-{$info['año_categorias']}-responsive{
		font-weight: bold;
		color: #ffa500;
		}
	</style>
</head>




<body class="body">
	<!-- BARRA DE NAVEGACION M/D -->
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

	<script src="../bar_nav_rutas_folder.js"></script>		
		<script src="../bar_nav.js"></script>	
		<script src="../bar_nav_eventos.js"></script>

		<a href="../error/error.php" class="href-error"></a>
	<a href="../../manga/index_manga.php" class="ruta-mangas"></a>
	<a href="../../hentai/index_hentai.php" class="ruta-hentai"></a>
   	<a href="../categorias/emision.php" class="ruta-en-emision"></a>
    <a href="../filtro/alfabetico.php" class="ruta-listado"></a>
	
	

	
	
	<div class="supremo">
		
		<main class="main">
			
			
			

			<div class="div-grid-h2"><h2>{$info['año_categorias']}</h2> </div>

			<a href="" class="href-siguiente"></a>
			<div class="grid-container">
   <?php \$index = 0; ?>
<?php foreach (\$itemsDataAccion as \$item): ?>
        <div class="grid-item i-<?php echo \$item['i']; ?>">
            <div class="new new-<?php echo \$item['i']; ?>">
                <div class="img-poster img-poster-<?php echo \$item['i']; ?>">
                    <img src="<?php echo \$item['imgSrc']; ?>" class="src-poster-<?php echo \$item['i']; ?>" alt="" title="">
					<div class="etiqueta-emision" id="etiqueta-emision-<?php echo \$item['i']; ?>">EMISION</div>
                    <div class="div-icon-video item-icono-<?php echo \$item['i']; ?>">
                        <i class="fa-regular fa-circle-down"></i>
                    </div>
                    <div class="container-reseña-poster">
                        <i class="icono-star fa-solid fa-thumbs-up"></i>
                        <span class="reseña-poster resena-poster-<?php echo \$item['i']; ?>">
                            <?php echo isset(\$anime_likes[\$item['l']]) ? \$anime_likes[\$item['l']] : 0; ?>
                        </span>
                    </div>
                </div>
                <div class="item-oculto item-<?php echo \$item['i']; ?>">
                    <p class="parrafos-<?php echo \$item['i']; ?>"><?php echo \$item['temporada']; ?></p>
                </div>
            </div>
            <div class="div-href">
                <a href="<?php echo \$item['href']; ?>" class="href-<?php echo \$item['i']; ?>"></a>
				<p class="temporada-enlace" id="temp-enlace-<?php echo \$item['i']; ?>"><?php echo \$item['temporada']; ?></p>
            </div>
        </div>
    <?php endforeach; ?>

</div>

</main>

		
	


		
	</div>
		
	

		
	


	
	






	<footer class="footer">
		
		
	</footer>

	
	
	<script src="../footer_folders.js"></script>

	<script src="../grid_poster.js"></script>



	
<script src="{$info['año_categorias']}.js"></script>
</body>
	

</html>
EOD;

    // Crear la ruta de archivo
    $file_path = "Full/anime/categorias/{$info['año_categorias']}.php";
    
    // Verificar si la carpeta existe, si no, crearla
    if (!is_dir("Full/anime/categorias")) {
        mkdir("Full/anime/categorias", 0777, true); // Crear la carpeta si no existe
    }
    
    // Guardar el archivo generado
    if (file_put_contents($file_path, $template) === false) {
        die("Error al crear el archivo: " . $file_path);
    }
}

// Cerrar la conexión a la base de datos
$conn->close();
?>