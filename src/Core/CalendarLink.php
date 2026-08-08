<?php

declare(strict_types=1);

namespace App\Core;

final class CalendarLink
{
    public static function google(string $titulo, string $descricao, string $dataYmd): string
    {
        $inicio = str_replace('-', '', $dataYmd);
        $fim = str_replace('-', '', date('Y-m-d', strtotime($dataYmd . ' +1 day')));

        $parametros = http_build_query([
            'action' => 'TEMPLATE',
            'text' => $titulo,
            'dates' => "{$inicio}/{$fim}",
            'details' => $descricao,
        ]);

        return 'https://calendar.google.com/calendar/render?' . $parametros;
    }

    public static function ics(string $titulo, string $descricao, string $dataYmd, int $id): string
    {
        $dataCompacta = str_replace('-', '', $dataYmd);
        $agora = gmdate('Ymd\THis\Z');

        $linhas = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Nero//Boletim//PT',
            'BEGIN:VEVENT',
            "UID:avaliacao-{$id}@nero-app",
            "DTSTAMP:{$agora}",
            "DTSTART;VALUE=DATE:{$dataCompacta}",
            'SUMMARY:' . self::escapar($titulo),
            'DESCRIPTION:' . self::escapar($descricao),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $linhas);
    }

    private static function escapar(string $texto): string
    {
        return str_replace([',', ';'], ['\,', '\;'], $texto);
    }
}
