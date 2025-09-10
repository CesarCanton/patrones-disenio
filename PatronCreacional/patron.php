<?php
//Interfaz que va a contener las clases que van a ser instanciadas
interface INotification{
    public function send($message);
}

//Clases concretas o clases producto

class EmailNotification implements INotification{
    public function send($message){
        echo "Enviando Email: $message\n";
    }
}
class SMSNotification implements INotification{
    public function send($message){
        echo "Enviando SMS: $message\n";
    }
}
class PushNotification implements INotification{
    public function send($message){
        echo "Enviando Push Notification: $message\n";
    }
}

//Creando nuestra fabrica
//De esta manera se evita mostrar la logica de instanciacion en el codigo 

class NotificationFactory{
    public static function create($type):INotification{
       return match($type){
            'email' => new EmailNotification(),
            'sms' => new SMSNotification(),
            'push' => new PushNotification(),
            default => throw new Exception("Tipo de notificación no soportado.\n"),
        };
    }
}
$emailNotification = NotificationFactory::create('email');
$emailNotification->send('¡Hola, tienes un nuevo mensaje!');