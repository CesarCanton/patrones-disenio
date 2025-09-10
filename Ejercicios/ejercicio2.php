<?php
//Ejercicio 2:  Estamos trabajando con distintas versiones de sistemas operativos windows 7 y windows 10 al compartir archivos como Word, Excel, PowerPoint, etc. debo crear un programa donde windows 7 pueda abrirse en windows 10.
//Utilizando el patron de diseño adapter.

//Interfaz protocolo ya que se encarga de implementar en el adaptador.
interface IArchivo {
    public function abrir($nombreArchivo);

}
interface IArchivoWindows7 {
    public function open($nombreArchivo);
}

class AdapterArchivo implements IArchivo {
    private IArchivoWindows7 $doc7;
    

    public function __construct(IArchivoWindows7 $archivoWindows7) {
        $this->doc7 = $archivoWindows7;
    }

    public function abrir($nombreArchivo) {
        // Convertir el formato del archivo si es necesario
        $this->doc7->open($nombreArchivo);
    }
}

class Word7 implements IArchivoWindows7 {
    public function open ($nombreArchivo){
        echo "abriendo documeto de word 7";
    }
}

class Excel7 implements IArchivoWindows7 {
    public function open ($nombreArchivo){
        echo "abriendo documeto de excel 7";
    }
}

class Word10 implements IArchivo {
    public function abrir($nombreArchivo) {
        echo "Abriendo documento de Word 10: $nombreArchivo\n";
    }
}

class Windows10System{
    public function abrirArchivo(IArchivo $archivo, $nombreArchivo) {
       return $archivo->abrir($nombreArchivo);
    }
}