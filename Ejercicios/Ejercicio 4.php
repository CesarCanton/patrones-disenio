<?php

// Tenemos un sistema donde mostramos mensajes en distintos tipos de salida, como por consola, formato JSON y archivo TXT. Debes crear un programa donde se muestren todos estos tipos de salidas.
// Para este propósito, aplica el patrón de diseño Strategy.

// Interfaz para la estrategia de salida
interface OutputStrategy {
    public function output($message);
}
// Estrategia para salida por consola
class ConsoleOutput implements OutputStrategy {
    public function output($message) {
        echo "Console Output: " . $message . PHP_EOL;
    }
}
// Estrategia para salida en formato JSON
class JsonOutput implements OutputStrategy {
    public function output($message) {
        echo json_encode(["message" => $message]) . PHP_EOL;
    }
}
// Estrategia para salida en archivo TXT
class TxtFileOutput implements OutputStrategy {
    private $filePath;
    public function __construct($filePath) {
        $this->filePath = $filePath;
    }
    public function output($message) {
        file_put_contents($this->filePath, $message . PHP_EOL, FILE_APPEND);
        echo "Message written to " . $this->filePath . PHP_EOL;
    }
}

// Contexto que utiliza la estrategia de salida
class MessagePrinter {
    private $strategy;
    public function __construct(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }
    public function setStrategy(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }
    public function printMessage($message) {
        $this->strategy->output($message);
    }
}
// Uso del patrón Strategy
$consolePrinter = new MessagePrinter(new ConsoleOutput());
$consolePrinter->printMessage("Hello, World!");
$jsonPrinter = new MessagePrinter(new JsonOutput());
$jsonPrinter->printMessage("Hello, World!");
$txtPrinter = new MessagePrinter(new TxtFileOutput("output.txt"));
$txtPrinter->printMessage("Hello, World!");
?>