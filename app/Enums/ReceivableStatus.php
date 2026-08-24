<?php

namespace App\Enums;

enum ReceivableStatus: int
{
    case Pending = 0;
    case Received = 1;

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendente',
            self::Received => 'Recebido',
        };
    }
}
