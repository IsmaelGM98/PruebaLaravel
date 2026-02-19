<?php

namespace App\Services;

class SuscriptionService
{
    public function validarCorreo(string $correo) {
        $dividir_correo = explode("@", $correo);
        //return $dividir_correo;

        if ($dividir_correo[1] === 'gmail.com') {
            return true;
        }

        return false;
    }
}
