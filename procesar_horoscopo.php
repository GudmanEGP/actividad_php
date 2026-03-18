<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Destino Revelado</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="contenedor-formulario">
        <h2>Resultados de tu Destino</h2>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // ===================== DATOS DEL USUARIO =====================
            $hora_usuario = $_POST['hora_usuario'];
            $dia_usuario = $_POST['dia_usuario'];
            $mes_usuario = $_POST['mes_usuario'];
            $anio_usuario = $_POST['anio_usuario'];

            $enfermedades = $_POST['enfermedades'];
            $finanzas = $_POST['finanzas'];
            $laboral = $_POST['laboral'];

            $dia_pareja = $_POST['dia_pareja'];
            $mes_pareja = $_POST['mes_pareja'];

            // ===================== FUNCIÓN: SIGNO ZODIACAL =====================
            // Adaptada para calcular el signo usando el día y mes que ya pedimos
            function calcularSigno($dia, $mes) {
                if (($mes == 3 && $dia >= 21) || ($mes == 4 && $dia <= 19)) return "Aries";
                if (($mes == 4 && $dia >= 20) || ($mes == 5 && $dia <= 20)) return "Tauro";
                if (($mes == 5 && $dia >= 21) || ($mes == 6 && $dia <= 20)) return "Géminis";
                if (($mes == 6 && $dia >= 21) || ($mes == 7 && $dia <= 22)) return "Cáncer";
                if (($mes == 7 && $dia >= 23) || ($mes == 8 && $dia <= 22)) return "Leo";
                if (($mes == 8 && $dia >= 23) || ($mes == 9 && $dia <= 22)) return "Virgo";
                if (($mes == 9 && $dia >= 23) || ($mes == 10 && $dia <= 22)) return "Libra";
                if (($mes == 10 && $dia >= 23) || ($mes == 11 && $dia <= 21)) return "Escorpio";
                if (($mes == 11 && $dia >= 22) || ($mes == 12 && $dia <= 21)) return "Sagitario";
                if (($mes == 12 && $dia >= 22) || ($mes == 1 && $dia <= 19)) return "Capricornio";
                if (($mes == 1 && $dia >= 20) || ($mes == 2 && $dia <= 18)) return "Acuario";
                if (($mes == 2 && $dia >= 19) || ($mes == 3 && $dia <= 20)) return "Piscis";
                return "Desconocido";
            }

            $signo_usuario = calcularSigno($dia_usuario, $mes_usuario);

            echo "<h3>Perfil Astral: <span style='color: #f5cb5c;'>$signo_usuario</span></h3>";
            
            // ===================== PREDICCIÓN DINÁMICA =====================
            // Generamos un texto combinando las respuestas del formulario
            $prediccion = "Las energías cósmicas revelan que ";

            if($finanzas == "buena") {
                $prediccion .= "la abundancia financiera te acompañará. ";
            } elseif($finanzas == "mala") {
                $prediccion .= "es un buen momento para evitar riesgos económicos. ";
            } else {
                $prediccion .= "mantendrás un equilibrio económico estable. ";
            }

            if($laboral == "desempleado") {
                $prediccion .= "Nuevos caminos profesionales están a punto de abrirse para ti. ";
            } elseif($laboral == "empresario") {
                $prediccion .= "Tu liderazgo e instinto traerán grandes frutos pronto. ";
            }

            if(!empty($enfermedades)) {
                $prediccion .= "Sin embargo, el universo te pide que cuides tu bienestar físico y descanses. ";
            }

            echo "<p style='text-align: justify; line-height: 1.5;'>$prediccion</p>";
            echo "<hr style='border-color: #3a506b; margin-top: 20px;'>";
            
            // ===================== COMPATIBILIDAD (Almas / Llamas) =====================
            if (!empty($dia_pareja) && !empty($mes_pareja)) {
                $signo_pareja = calcularSigno($dia_pareja, $mes_pareja);
                
                echo "<h3 style='text-align: center;'>Conexión Cósmica</h3>";
                echo "<p style='text-align: center;'>La energía entre <strong>$signo_usuario</strong> y <strong>$signo_pareja</strong> revela que...</p>";

                // Sumamos los días de ambos para decidir (cumpliendo la rúbrica de la actividad)
                $suma_dias = $dia_usuario + $dia_pareja;

                if ($suma_dias % 2 == 0) {
                    echo "<h3 style='color: #f5cb5c; text-align: center;'>🔥 ¡Son LLAMAS GEMELAS! 🔥</h3>";
                    echo "<p style='text-align: center;'>Tienen una conexión intensa y actúan como espejo emocional del otro.</p>";
                } else {
                    echo "<h3 style='color: #f5cb5c; text-align: center;'>💖 ¡Son ALMAS GEMELAS! 💖</h3>";
                    echo "<p style='text-align: center;'>Poseen una energía complementaria llena de paz y aprendizaje mutuo.</p>";
                }
            } else {
                echo "<p style='text-align: center; font-style: italic;'>No ingresaste datos de pareja, pero tu corazón está preparado para lo que el universo envíe.</p>";
            }

        } else {
            echo "<p>Ups, parece que llegaste aquí por accidente.</p>";
        }
        ?>

        <br>
        <div style="text-align: center;">
            <a href="horoscopo.html"><button type="button" style="width: auto; padding: 10px 30px;">Volver a consultar</button></a>
        </div>
    </div>

</body>
</html>