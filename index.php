<?php

require __DIR__ . "/vendor/autoload.php";
use View\VistaPersonaje;
use App\Controller\PersonajeController;

$vista = new VistaPersonaje();
$controller = new PersonajeController($vista);

$controller->estadisticas();