<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $empresa = htmlspecialchars($_POST['empresa']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    // ACÁ PODÉS ENVIAR EMAIL O GUARDAR EN BD
    // mail("tucorreo@dominio.com", "Nueva propuesta", $mensaje);

    header("Location: index.php#contacto");
}
