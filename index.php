<?php

require __DIR__ . "/vendor/autoload.php";
use Views\VistaPersonaje;
use Controllers\PersonajeController;

$vista = new VistaPersonaje();
$controller = new PersonajeController($vista);

$controller->estadisticas();