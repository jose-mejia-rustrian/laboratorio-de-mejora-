<?php
//funcion sin parametros
function mostrar_titulo(){
    echo"<h1>registro estudiante</h1>";
}
// funcion con parametros
function calculo_promedio($notas){
    $suma = 0;
    $cantidad = 0;

    foreach($notas as $n){
        $suma += $n;
        $cantidad++;
    }
    return $notas / $cantidad;
}
 function aumento_edad($edad,$anios){
    return $edad + $anios;
 }
//registro de variables
    $nombre = "jose Alexander Mejia Monroy";
    $edad = 14;
    $notas[95,62,58,59,70];
    $promedio = calculo_promedio($notas);
    $edad_futura = aumento_edad($edad,5);
    $contenidoseguro = htmlspecialchars($nombre);

 unset($notas[2]);

estudiante[
    "nombre" => $contenidoseguro;
    "edad" => $edad;
    "promedio" => $promedio;
    "edad_futura" => $edad_futura;
]
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estudiante</title>
</head>

<body>
    <div class="contenedor">
        <h2>regitro estudiante</h2>
        <p><strong>nombre</strong><?php echo estudiante["nombre"]?></p>
        <p><strong>edad</strong><?php echo estudiante["edad"]?></p>
        <p><strong>promedio</strong><?php echo estudiante["promedio"]?></p>
        <p><strong>edad_futura</strong><?php echo estudiante["edad"]?></p>
    </div>
</body>

</html>