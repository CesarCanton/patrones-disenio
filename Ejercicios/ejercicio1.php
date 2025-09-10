<?php
//creacion de personajes
interface IPersonaje
{
    public function atacar();
    public function velocidad();
}

class Zombie implements IPersonaje
{
    public function atacar()
    {
        return "Ataque fácil: Golpe ligero.";
    }
    public function velocidad()
    {
        return "Velocidad baja: Se mueve lentamente.";
    }
}
class Esqueleto implements IPersonaje
{
    public function atacar()
    {
        return "Ataque medio: Golpe fuerte.";
    }
    public function velocidad()
    {
        return "Velocidad media: Se mueve con rapidez.";
    }
}

class PersonajeFactory
{
    public static function create($type): IPersonaje
    {
        return match ($type) {
            'facil' => new Esqueleto(),
            'medio' => new Zombie(),
            default => throw new Exception("Tipo de dificultad no soportado.\n"),
        };
    }
}

$personaje1= PersonajeFactory::create('facil');