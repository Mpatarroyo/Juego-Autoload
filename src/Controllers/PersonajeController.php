<?php

namespace Controllers;

use Models\Mago;
use Models\Tanque;
use Models\Guerrero;
use Views\VistaPersonaje;

class PersonajeController
{
    private $vista;


    public function __construct(VistaPersonaje $vista)
    {
        $this->vista = $vista;
    }

    public function estadisticas()
    {
        $Personajes = array(
            new Mago(70, 50, 50, 100),
            new Tanque(20, 100, 30, 80),
            new Guerrero(50, 80, 100, 90),

        );

        $this->vista->mostrarTablas($Personajes);
    }
}
