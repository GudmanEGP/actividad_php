<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Perfil Astral</title>
    
    <link rel="stylesheet" href="estilos.css">

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $genero = $_POST['genero'];

        if ($genero == "mujer") {
            // Tonos cálidos (Rojos oscuros, terracota, naranja pastel)
            $color_fondo_body = "#4a1515"; 
            $color_fondo_form = "#7a2a2a"; 
            $color_acento = "#ffb380"; 
            $color_borde = "#a83c3c";
        } else if ($genero == "hombre") {
            // Tonos fríos (Azules oscuros, gris azulado, cian claro)
            $color_fondo_body = "#0d1b2a"; 
            $color_fondo_form = "#1b263b"; 
            $color_acento = "#778da9"; 
            $color_borde = "#415a77";
        }

        // 3. Imprimimos un bloque CSS extra que sobrescribe solo los colores de estilos.css
        echo "
        <style>
            body { background-color: $color_fondo_body; }
            .contenedor-formulario {
                background-color: $color_fondo_form;
                border-top: 4px solid $color_acento;
            }
            h2, legend { color: $color_acento; }
            fieldset, input, select { border-color: $color_borde; }
            input, select { background-color: $color_fondo_body; }
            button { background-color: $color_acento; color: #000; }
        </style>
        ";
    }
    ?>
</head>
<body>

    <div class="contenedor-formulario">
        <h2>Perfil Registrado con Éxito</h2>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Recolectamos los datos básicos
            $nombre = $_POST['nombre'];
            $apellido_p = $_POST['apellido_p'];
            $apellido_m = $_POST['apellido_m'];
            $nick = $_POST['nick'];
            $correo = $_POST['correo'];
            
            // ucfirst() pone la primera letra en mayúscula
            $genero_texto = ucfirst($_POST['genero']); 

            // Mostramos la información
            echo "<h3>¡Bienvenido/a, <strong>$nick</strong>!</h3>";
            echo "<p><strong>Nombre Completo:</strong> $nombre $apellido_p $apellido_m</p>";
            echo "<p><strong>Correo:</strong> $correo</p>";
            echo "<p><strong>Género:</strong> $genero_texto</p>";

            echo "<hr style='border-color: rgba(255,255,255,0.2); margin: 20px 0;'>";
            echo "<h3>Tus Fuentes Astrales:</h3>";
            
            // Verificamos las casillas de verificación (checkboxes)
            // Como las nombramos paginas[] en el HTML, PHP las recibe como un arreglo (lista)
            if (!empty($_POST['paginas'])) {
                echo "<ul>";
                foreach ($_POST['paginas'] as $pagina) {
                    echo "<li>$pagina</li>";
                }
                echo "</ul>";
            } else {
                echo "<p>No seleccionaste ninguna página de horóscopo.</p>";
            }

        } else {
            echo "<p>No se recibieron datos del formulario.</p>";
        }
        ?>

        <br>
        <a href="registro.html"><button type="button" style="margin-top: 15px;">Registrar otro perfil</button></a>
    </div>

</body>
</html>