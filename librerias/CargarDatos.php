<?php
require_once(__DIR__ . '/../model/AnimalModel.php');
require_once(__DIR__ . '/../model/AdoptanteModel.php');
require_once(__DIR__ . '/../model/AdopcionModel.php');
require_once(__DIR__ . '/../librerias/DB.php');

function CargarDatos() {
    
    $animalModel = new AnimalModel();
    $adoptanteModel = new AdoptanteModel();
    
    // Cambiar la forma de pasar los datos
    $datosAnimal1 = [
        'nombre' => "Fido",
        'especie' => "Perro",
        'raza' => "Labrador",
        'edad' => 3,
        'sexo' => "Macho",
        'caracteristicas' => "Color dorado",
        'fechaIngreso' => "2025-06-20",
        'estado' => "listo para adopcion"
    ];
    $animalModel->agregarAnimal($datosAnimal1);

    $datosAnimal2 = [
        'nombre' => "Luna",
        'especie' => "Gato",
        'raza' => "Siames",
        'edad' => 2,
        'sexo' => "Hembra",
        'caracteristicas' => "Ojos celestes",
        'fechaIngreso' => "2025-06-22",
        'estado' => "listo para adopcion"
    ];
    $animalModel->agregarAnimal($datosAnimal2);
    
    $datosAnimal3 = [
        'nombre' => "Rocky",
        'especie' => "Perro",
        'raza' => "Cruza",
        'edad' => 4,
        'sexo' => "Macho",
        'caracteristicas' => "Negro y blanco",
        'fechaIngreso' => "2025-06-20",
        'estado' => "en proceso"
    ];
    $animalModel->agregarAnimal($datosAnimal3);

    $adoptanteModel->agregarAdoptante("Juan Pérez", "12345678", "Av. Siempre Viva 123", "1234-5678", "juan@mail.com", true);
    $adoptanteModel->agregarAdoptante("Ana Gómez", "87654321", "Calle Falsa 456", "4321-8765", "ana@mail.com", true);
    $adoptanteModel->agregarAdoptante("María López", "11223344", "Paseo de la Adopción 789", "5555-4444", "maria@mail.com", false);
    
    $adopcionModel = new AdopcionModel();
    $adopcionModel->agregarAdopcion(1, 1, "2025-06-25");
}