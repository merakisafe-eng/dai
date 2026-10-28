<?php

namespace App\Helpers;

use App\Models\ConfiguracionModel;

class PasswordHelper
{
    private static $configModel;

    private static function getConfig()
    {
        if (!self::$configModel) {
            self::$configModel = new ConfiguracionModel();
        }
        return self::$configModel;
    }

    public static function validar($password)
    {
        $config = self::getConfig();
        $errores = [];

        // Longitud mínima
        $minLength = (int) $config->getValor('password_min_length', 8);
        if (strlen($password) < $minLength) {
            $errores[] = "La contraseña debe tener al menos $minLength caracteres";
        }

        // Mayúscula
        if ($config->getValor('password_require_uppercase', 1) == 1) {
            if (!preg_match('/[A-Z]/', $password)) {
                $errores[] = 'La contraseña debe contener al menos una mayúscula';
            }
        }

        // Minúscula
        if ($config->getValor('password_require_lowercase', 1) == 1) {
            if (!preg_match('/[a-z]/', $password)) {
                $errores[] = 'La contraseña debe contener al menos una minúscula';
            }
        }

        // Número
        if ($config->getValor('password_require_number', 1) == 1) {
            if (!preg_match('/[0-9]/', $password)) {
                $errores[] = 'La contraseña debe contener al menos un número';
            }
        }

        // Carácter especial
        if ($config->getValor('password_require_special', 1) == 1) {
            if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
                $errores[] = 'La contraseña debe contener al menos un carácter especial (!@#$%^&* etc.)';
            }
        }

        return $errores;
    }

    public static function esSegura($password)
    {
        return empty(self::validar($password));
    }
}