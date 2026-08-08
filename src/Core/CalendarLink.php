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
}
