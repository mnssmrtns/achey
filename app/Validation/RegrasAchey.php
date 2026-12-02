<?php

namespace App\Validation;

class RegrasAchey
{
    /** A data do achado não pode ser posterior a hoje. */
    public function data_nao_futura(?string $data): bool
    {
        return $data === null || $data === '' || $data <= date('Y-m-d');
    }
}
