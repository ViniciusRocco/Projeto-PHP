<?php

declare(strict_types=1);

namespace App\Services;

class Mailer
{
    public function sendServiceFinished(array $service): bool
    {
        $to = (string) $service['user_email'];
        $subject = 'Serviço finalizado - JM Informática';
        $message = sprintf(
            "Olá, %s!\n\nO serviço #%d (%s) foi finalizado.\nValor: R$ %s\nComissão: R$ %s\n",
            $service['user_name'],
            $service['id_service'],
            $service['description'],
            number_format((float) $service['price'], 2, ',', '.'),
            number_format((float) $service['commission_user'], 2, ',', '.')
        );


        
        $sent = false;
        if (filter_var(config('MAIL_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN)) {
            $from = (string) config('MAIL_FROM', 'nao-responda@jminformatica.local');
            $sent = mail($to, $subject, $message, "From: {$from}\r\nContent-Type: text/plain; charset=UTF-8");
        }

        $this->writeLog($to, $subject, $message, $sent);
        return $sent;
    }

    private function writeLog(string $to, string $subject, string $message, bool $sent): void
    {
        $directory = ROOT_PATH . '/storage/logs';
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $record = [
            'date' => date(DATE_ATOM),
            'to' => $to,
            'subject' => $subject,
            'message' => $message,
            'native_mail_sent' => $sent,
        ];
        file_put_contents(
            $directory . '/mail.log',
            json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }
}
