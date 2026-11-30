<?php

// 1. El contrato que todos deben cumplir
interface Notification
{
    public function send(string $message): void;
}

// 2. Clase concreta para Email
final class EmailNotification implements Notification
{
    public function __construct(private string $to) {}

    public function send(string $message): void
    {
        // Simulamos el envío
        echo "[EMAIL a {$this->to}]: {$message}\n";
    }
}

// 3. Clase concreta para SMS
final class SmsNotification implements Notification
{
    public function __construct(private string $to) {}

    public function send(string $message): void
    {
        echo "[SMS a {$this->to}]: {$message}\n";
    }
}

// 4. LA CLASE NUEVA (Ejercicio 2: WhatsApp)
final class WhatsAppNotification implements Notification
{
    public function __construct(private string $to) {}

    public function send(string $message): void
    {
        echo "[WHATSAPP a {$this->to}]: {$message}\n";
    }
}

// 5. La Fábrica (Factory) que reemplaza a los ifs
class NotificationFactory
{
    public static function create(string $type, string $destino): Notification
    {
        return match ($type) {
            'email' => new EmailNotification($destino),
            'sms'   => new SmsNotification($destino),
            'whatsapp' => new WhatsAppNotification($destino), // ¡Acá agregamos el nuevo tipo!
            default => throw new InvalidArgumentException(
                "Tipo de notificacion no soportado: {$type}"
            ),
        };
    }
}