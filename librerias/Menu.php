<?php
require_once('Opcion.php');
require_once('Util.php');

class Menu {
    private $titulo;
    private $opciones;

    function __construct($titulo, $opciones = []) {
        $this->titulo = $titulo;
        $this->opciones = $opciones;
    }

    private function mostrar() {
        system('clear');
        mostrar($this->titulo);
        mostrar(str_repeat('-', strlen($this->titulo)));

        foreach ($this->opciones as $key => $opcion) {
            $numero = $key + 1;
            if ($opcion->getNombre() == 'Volver' || $opcion->getNombre() == 'Salir') {
                $numero = 0;
            }
            mostrar("\033[1;32m{$numero}\033[0m - {$opcion->getNombre()}");
        }
    }

    public function elegir() {
        $this->mostrar();
        do {
            $entrada = leer("Elige una opción: ");
            if ($entrada === "0") {
                foreach ($this->opciones as $opc) {
                    if ($opc->getNombre() == 'Volver' || $opc->getNombre() == 'Salir') {
                        return $opc;
                    }
                }
            }
            $indice = intval($entrada) - 1;
        } while (!isset($this->opciones[$indice]));

        return $this->opciones[$indice];
    }
    
    public function ejecutar() {
        do {
            $opcion = $this->elegir();
            $accion = $opcion->getAccion();

            if ($accion instanceof Menu) {
                $accion->ejecutar(); // Es un submenú, lo ejecutamos
            } elseif (is_callable($accion)) {
                call_user_func($accion); // Es una función, la llamamos
            }
            
            // Salimos del bucle si la opción es "Salir" o "Volver"
            if ($opcion->getNombre() == 'Salir' || $opcion->getNombre() == 'Volver') {
                return;
            }

        } while (true);
    }
}