<!doctype html>
    <html lang="es">
        <head>
            <meta charset="utf-8" name="viewport" content="width=device-width,initial-scale=1">
            <title>4 · Sensores</title><link rel="stylesheet" href="estilo.css">
        </head>
        <body>
            <h1>4 · Sensores</h1>
            
            <?php
            $modulos = [
                ["nombre" => "Puente de mando", "lecturas" => [22, 24, 23]],
                ["nombre" => "Sala de máquinas", "lecturas" => [35, 38, 41]],
                ["nombre" => "Enfermería", "lecturas" => [21, 22, 23]],
                ["nombre" => "Reactor", "lecturas" => [42, 45, 48]]
            ];
            function calcularMedia($lecturas) {
                $suma = 0;
                foreach ($lecturas as $temperatura) {
                    $suma += $temperatura; // faltaba el + para acumular, antes pisaba el valor
                }
                $media = $suma / count($lecturas);
                return $media; // tenía echo en vez de return y no devolvía nada
            }
            $alertas = 0; // faltaba el punto y coma al final
            foreach ($modulos as $modulo) {
                $nombre = $modulo["nombre"];
                $lecturas = $modulo["lecturas"]; // la clave del array es "lecturas", no "temperaturas"
                $media = calcularMedia($lecturas); // faltaba pasarle $lecturas por parámetro
                echo "<p>$nombre: $media grados";
                if ($media > 30) { // el signo estaba al revés (<), tiene que ser > 30
                    echo " - ALERTA";
                    $alertas++;
                }
                echo "</p>";
            }
            echo "<h2>Total de alertas: $alertas</h2>";
            ?>
            <p>
                <a href="index.html">Volver al centro de mando</a>
            </p>
        </body>
    </html>

