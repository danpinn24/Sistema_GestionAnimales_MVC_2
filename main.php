<?php
// Incluir todas las clases y funciones necesarias
require_once(__DIR__ . '/librerias/Menu.php');
require_once(__DIR__ . '/librerias/Opcion.php');
require_once(__DIR__ . '/librerias/Util.php');
require_once(__DIR__ . '/librerias/DB.php');
require_once(__DIR__ . '/librerias/CargarDatos.php');
require_once(__DIR__ . '/controller/AnimalController.php');
require_once(__DIR__ . '/controller/AdoptanteController.php');
require_once(__DIR__ . '/controller/AdopcionController.php');
require_once(__DIR__ . '/model/AnimalModel.php');
require_once(__DIR__ . '/model/AdoptanteModel.php');
require_once(__DIR__ . '/model/AdopcionModel.php');
require_once(__DIR__ . '/entidad/Animal.php');
require_once(__DIR__ . '/entidad/Adoptante.php');
require_once(__DIR__ . '/entidad/Adopcion.php');


// 1. Cargar datos de prueba
CargarDatos();

// Muestra el encabezado del sistema
mostrar("\n");
mostrar("\033[1;34m====================================\n");
mostrar("\033[1;31mSistema de Gestión de Adopciones de Animales\n");
mostrar("\033[1;34m====================================\n");
mostrar("\033[1;31m(C) 2025\n");
mostrar("\033[1;34m====================================\n");
mostrar("\n");

// 2. Instanciar los controladores
$animalesController = new AnimalController();
$adoptantesController = new AdoptanteController();
$adopcionesController = new AdopcionController();

// 3. Crear los menús secundarios
$menuAnimales = new Menu("Gestión de Animales", [
    new Opcion("Registrar nuevo animal", [$animalesController, 'registrar']),
    new Opcion("Modificar animal", [$animalesController, 'modificar']),
    new Opcion("Borrar animal", [$animalesController, 'borrar']),
    new Opcion("Listar todos los animales", [$animalesController, 'listar']),
    new Opcion("Ver detalles de animal", [$animalesController, 'verDetalles']),
    new Opcion("Volver", function() {}),
]);

$menuAdoptantes = new Menu("Gestión de Adoptantes", [
    new Opcion("Registrar nuevo adoptante", [$adoptantesController, 'registrar']),
    new Opcion("Modificar adoptante", [$adoptantesController, 'modificar']),
    new Opcion("Borrar adoptante", [$adoptantesController, 'borrar']),
    new Opcion("Ver detalles de adoptante", [$adoptantesController, 'verDetalles']),
    new Opcion("Volver", function() {}),
]);

$menuAdopciones = new Menu("Gestión de Adopciones", [
    new Opcion("Ver animales disponibles", [$adopcionesController, 'verAnimalesDisponibles']),
    new Opcion("Ver adoptantes habilitados", [$adopcionesController, 'verAdoptantesHabilitados']),
    new Opcion("Realizar una adopción", [$adopcionesController, 'realizarAdopcion']),
    new Opcion("Modificar una adopción", [$adopcionesController, 'modificarAdopcion']),
    new Opcion("Borrar una adopción", [$adopcionesController, 'borrarAdopcion']),
    new Opcion("Ver historial de adopciones", [$adopcionesController, 'listarAdopciones']),
    new Opcion("Ver detalles de una adopción", [$adopcionesController, 'verDetallesAdopcion']),
    new Opcion("Volver", function() {}),
]);

// 4. Crear el menú principal, usando los menús secundarios como opciones
$menuPrincipal = new Menu("Menú Principal", [
    new Opcion("Gestión de Animales", $menuAnimales),
    new Opcion("Gestión de Adoptantes", $menuAdoptantes),
    new Opcion("Gestión de Adopciones", $menuAdopciones),
    new Opcion("Salir", function() {}),
]);

// Iniciar el ciclo principal de la aplicación
$menuPrincipal->ejecutar();

?>