<?php
// C:\xampp\htdocs\dai\app\Helpers\DenunciaHelper.php

namespace App\Helpers;

class DenunciaHelper
{
    /**
     * Opciones de canal de ingreso (Paso 2)
     */
    public static function getCanales()
    {
        return [
            'virtual' => 'Virtual',
            'presencial' => 'Presencial',
            'telefonico' => 'Telefónico'
        ];
    }

    /**
     * Opciones de notificación según canal (Paso 2)
     */
    public static function getNotificaciones($canal = null)
    {
        $opciones = [
            'virtual' => [
                'portal_web' => 'Portal Web institucional',
                'sri_movil' => 'SRI Móvil',
                'quipux' => 'Quipux',
                'correo_buzon' => 'Correo Buzón de denuncias administrativas',
                'correo_jdai' => 'Correo JDAI'
            ],
            'presencial' => [
                'centros_atencion' => 'Centros de atención'
            ],
            'telefonico' => [
                'cat' => 'CAT'
            ]
        ];

        if ($canal) {
            return $opciones[$canal] ?? [];
        }
        return $opciones;
    }

    /**
     * Determina si el campo No. Trámite es obligatorio (Paso 3)
     */
    public static function esNoTramiteObligatorio($canal, $notificacion)
    {
        // Virtual + Quipux
        if ($canal == 'virtual' && $notificacion == 'quipux') return true;
        // Presencial + Centros de atención
        if ($canal == 'presencial' && $notificacion == 'centros_atencion') return true;
        return false;
    }

    /**
     * Verifica si el campo No. Trámite es obligatorio
     */
    public static function getEstados()
    {
        return [
            'abierta' => 'Abierta',
            'asignada' => 'Asignada',
            'finalizada' => 'Finalizada'
        ];
    }

    /**
     * Colores de estado para badges
     */
    public static function getEstadoColor($estado)
    {
        return match($estado) {
            'abierta' => 'bg-warning',
            'asignada' => 'bg-info',
            'finalizada' => 'bg-success',
            default => 'bg-secondary'
        };
    }

    /**
     * Obtiene el label de una notificación
     */
    public static function getNotificacionLabel($key)
    {
        $todas = array_merge(
            self::getNotificaciones('virtual'),
            self::getNotificaciones('presencial'),
            self::getNotificaciones('telefonico')
        );
        return $todas[$key] ?? $key;
    }

    /**
     * Calcula la fecha fin de completar información (Paso 5)
     * Fecha solicitud + 10 días
     */
    public static function calcularFechaFinCompletar($fecha_solicitud)
    {
        $fecha = new \DateTime($fecha_solicitud);
        $fecha->modify('+10 days');
        return $fecha->format('Y-m-d');
    }
}