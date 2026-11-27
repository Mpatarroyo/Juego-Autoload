<?php


namespace Views;

class VistaPersonaje
{


    public function mostrarTablas($Personajes)
    {
        foreach ($Personajes as $Personaje) {
            $rol = $Personaje->getRol();
            $nombreAtributo = "";
            $valorAtributo = "";

            if ($rol == "Mago") {
                $nombreAtributo = "Mana";
                $valorAtributo = $Personaje->getMana();
                echo '<img style="width: 150px; height: 250px;" src="https://static.wikia.nocookie.net/omniheroes-game/images/d/d3/Arcane_Dorabella.jpg/revision/latest?cb=20251209102708" alt=""> <br>';
            } elseif ($rol == "Tanque") {
                $nombreAtributo = "RedDaño";
                $valorAtributo = $Personaje->getRedDano();
                echo '<img style="width: 150px; height: 250px;" src="https://static.wikia.nocookie.net/omniheroes-game/images/d/d8/Amaterasu.jpg/revision/latest?cb=20250214134728" alt=""> <br>';
            } elseif ($rol == "Guerrero") {
                $nombreAtributo = "Fuerza";
                $valorAtributo = $Personaje->getFuerza();
                echo '<img style="width: 150px; height: 250px;" src="https://static.wikia.nocookie.net/omniheroes-game/images/0/0c/Elowyn.jpg/revision/latest?cb=20240617184813" alt=""> <br>';
            }

            echo "<b>Rol:</b><i>$rol</i><br>";
            echo "<table border='1'>";
            echo "<tr><th>Velocidad</th><th>Defensa</th><th>Ataque</th><th>$nombreAtributo</th></tr>";
            echo "<tr>";
            echo "<td>" . $Personaje->getVelocidad() . "</td>";
            echo "<td>" . $Personaje->getDefensa() . "</td>";
            echo "<td>" . $Personaje->getAtaque() . "</td>";
            echo "<td>$valorAtributo</td>";
            echo "</tr>";
            echo "</table><br>";
        }
    }
}
