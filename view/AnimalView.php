<?php
class AnimalView {
    public function pedirEntrada($mensaje) {
        echo $mensaje;
        return trim(fgets(STDIN));
    }
    
    public function mostrarListaAnimales($animales) {
        echo "===== Lista de Animales =====" . PHP_EOL;
        if (empty($animales)) {
            echo "No hay animales registrados." . PHP_EOL;
        } else {
            foreach ($animales as $animal) {
                echo $animal . PHP_EOL;
            }
        }
    }

    public function pedirDatosRegistroAnimal() {
        echo "===== Registrar Nuevo Animal =====" . PHP_EOL;
        $datos = [];
        $datos['nombre'] = $this->pedirEntrada("Ingrese el nombre del animal: ");
        $datos['especie'] = $this->pedirEntrada("Ingrese la especie del animal (ej. 'Perro', 'Gato'): ");
        $datos['raza'] = $this->pedirEntrada("Ingrese la raza del animal: ");
        
        do {
            $inputEdad = $this->pedirEntrada("Ingrese la edad del animal (solo números): ");
            if (is_numeric($inputEdad) && $inputEdad >= 0) {
                $datos['edad'] = (int)$inputEdad;
            } else {
                echo "Entrada inválida. Por favor, ingrese un número para la edad." . PHP_EOL;
            }
        } while (!isset($datos['edad']));
        
        $datos['sexo'] = $this->pedirEntrada("Ingrese el sexo del animal (Macho/Hembra): ");
        $datos['caracteristicas'] = $this->pedirEntrada("Ingrese características físicas: ");
        $datos['fechaIngreso'] = date('Y-m-d');
        
        do {
            $estadoOpcion = $this->pedirEntrada("Seleccione el estado de adopción (1: Listo, 2: En proceso, 3: Adoptado): ");
            $estados = ['1' => 'listo para adopcion', '2' => 'en proceso', '3' => 'adoptado'];
            $datos['estado'] = $estados[$estadoOpcion] ?? null;
            if ($datos['estado'] === null) {
                echo "Opción inválida. Intente de nuevo." . PHP_EOL;
            }
        } while ($datos['estado'] === null);

        return $datos;
    }

    public function mostrarDetallesAnimal($animal) {
        echo "\n--- Detalles del Animal ---" . PHP_EOL;
        echo "ID: " . $animal->getId() . PHP_EOL;
        echo "Nombre: " . $animal->getNombre() . PHP_EOL;
        echo "Especie: " . $animal->getEspecie() . PHP_EOL;
        echo "Raza: " . $animal->getRaza() . PHP_EOL;
        echo "Edad: " . $animal->getEdad() . PHP_EOL;
        echo "Sexo: " . $animal->getSexo() . PHP_EOL;
        echo "Características Físicas: " . $animal->getCaracteristicasFisicas() . PHP_EOL;
        echo "Fecha de Ingreso: " . $animal->getFechaIngreso() . PHP_EOL;
        echo "Estado: " . $animal->getEstado() . PHP_EOL;
        echo "--------------------------" . PHP_EOL;
    }

    public function mostrarMensajeExito($mensaje) {
        echo "✅ " . $mensaje . PHP_EOL;
    }

    public function mostrarMensajeError($mensaje) {
        echo "❌ " . $mensaje . PHP_EOL;
    }
    
    public function pedirId($entidad) {
        return (int) $this->pedirEntrada("Ingrese el ID del {$entidad}: ");
    }
    
    public function pedirDatosModificacion($animal) {
        echo "Deje en blanco para mantener el valor actual." . PHP_EOL;
        $datos = [];
        $datos['nombre'] = $this->pedirEntrada("Nombre [{$animal->getNombre()}]: ");
        $datos['especie'] = $this->pedirEntrada("Especie [{$animal->getEspecie()}]: ");
        $datos['raza'] = $this->pedirEntrada("Raza [{$animal->getRaza()}]: ");
        $datos['edad'] = $this->pedirEntrada("Edad [{$animal->getEdad()}]: ");
        $datos['sexo'] = $this->pedirEntrada("Sexo [{$animal->getSexo()}]: ");
        $datos['caracteristicasFisicas'] = $this->pedirEntrada("Características físicas [{$animal->getCaracteristicasFisicas()}]: ");
        $datos['estado'] = $this->pedirEntrada("Estado de adopción [{$animal->getEstado()}]: ");
        return array_filter($datos, fn($valor) => $valor !== '');
    }

    public function pedirConfirmacionBorrado($nombre) {
        $respuesta = $this->pedirEntrada("¿Estás seguro/a de que querés borrar a '{$nombre}'? (s/n): ");
        return strtolower($respuesta) === 's';
    }
}