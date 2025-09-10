<?php


//Ejercicio 3: crear un programa donde sea posible añadir diferentes armas a ciertos personajes de videojuegos. Debes utilizar al menos dos personajes para este ejercicio.
//Se utilizara el patron de diseño Decorator para este ejercicio.

abstract class Personaje {
    protected $nombre;

    public function __construct($nombre) {
        $this->nombre = $nombre;
    }

    abstract public function getDescripcion();
}

class Guerrero extends Personaje {
    public function getDescripcion() {
        return "Guerrero: " . $this->nombre;
    }
}

class Mago extends Personaje {
    public function getDescripcion() {
        return "Mago: " . $this->nombre;
    }
}

abstract class ArmaDecorator extends Personaje {
    protected $personaje;

    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }

    abstract public function getDescripcion();
}

class Espada extends ArmaDecorator {
    public function getDescripcion() {
        return $this->personaje->getDescripcion() . " con Espada";
    }
}

class VaritaMagica extends ArmaDecorator {
    public function getDescripcion() {
        return $this->personaje->getDescripcion() . " con Varita Mágica";
    }
}

// Crear personajes
$guerrero = new Guerrero("Aragorn");
$mago = new Mago("Gandalf");

// Añadir armas a los personajes
$guerreroConEspada = new Espada($guerrero);
$magoConVarita = new VaritaMagica($mago);
