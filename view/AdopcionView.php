<?php
class AdopcionView {
    public function mostrarMensaje($mensaje) {
        echo $mensaje . "\n";
    }

    public function leerEntrada($mensaje = "") {
        echo $mensaje;
        return trim(fgets(STDIN));
    }
    
    public function mostrarAnimalesDisponibles($listos) {
        echo "\nAnimales listos para adopción:\n";
        foreach ($listos as $animal) {
            echo "ID: " . $animal->getId() . " - Nombre: " . $animal->getNombre() . " - Especie: " . $animal->getEspecie() . "\n";
        }
    }

    public function mostrarAdoptantesHabilitados($habilitados) {
        echo "\nAdoptantes habilitados:\n";
        foreach ($habilitados as $adoptante) {
            echo "ID: " . $adoptante->getId() . " - Nombre: " . $adoptante->getNombre() . "\n";
        }
    }
    
    public function mostrarListaAdopciones($adopciones) {
        echo "===== Historial de Adopciones =====" . PHP_EOL;
        foreach ($adopciones as $adopcion) {
            echo $adopcion . PHP_EOL;
        }
        echo "====================================" . PHP_EOL;
    }

    public function mostrarDetallesAdopcion($adopcion, $animal, $adoptante) {
        echo "\n--- Detalles de la Adopción ---" . PHP_EOL;
        echo "ID de Adopción: " . $adopcion->getIdAdopcion() . PHP_EOL;
        echo "Fecha de Adopción: " . $adopcion->getFechaAdopcion() . PHP_EOL;
        echo "\n--- Información del Animal ---" . PHP_EOL;
        echo "ID: " . $animal->getId() . PHP_EOL;
        echo "Nombre: " . $animal->getNombre() . PHP_EOL;
        echo "Especie: " . $animal->getEspecie() . PHP_EOL;
        echo "\n--- Información del Adoptante ---" . PHP_EOL;
        echo "ID: " . $adoptante->getId() . PHP_EOL;
        echo "Nombre: " . $adoptante->getNombre() . PHP_EOL;
        echo "DNI: " . $adoptante->getDni() . PHP_EOL;
        echo "----------------------------------" . PHP_EOL;
    }
    
    public function pedirDatosModificacionAdopcion($adopcion) {
        echo "\n--- Modificar Adopción ---\n";
        echo "Deje en blanco para no modificar el valor." . PHP_EOL;

        $datos = [];
        $animal = $this->leerEntrada("Nuevo ID de Animal [{$adopcion->getIdAnimal()}]: ");
        if (!empty($animal) && is_numeric($animal)) {
            $datos['idAnimal'] = (int)$animal;
        }

        $adoptante = $this->leerEntrada("Nuevo ID de Adoptante [{$adopcion->getIdAdoptante()}]: ");
        if (!empty($adoptante) && is_numeric($adoptante)) {
            $datos['idAdoptante'] = (int)$adoptante;
        }

        return $datos;
    }
}