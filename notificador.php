<?php

date_default_timezone_set('America/Lima');

$datos = [
    'titulo' => 'Conexion servidor',
    'mensaje' => 'Server Status: ok - ' . date('H:i')
];

$ch = curl_init('http://localhost:3000/notify');

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$respuesta = curl_exec($ch);

curl_close($ch);

echo $respuesta;