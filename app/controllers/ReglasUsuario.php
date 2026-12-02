<?php
declare(strict_types=1);

namespace App\Controllers;

trait ReglasUsuario
{
    private function errorPassword(string $password, string $confirmacion): ?string
    {
        if (mb_strlen($password) < 8) return 'La contraseña debe tener al menos 8 caracteres.';
        if (mb_strlen($password) > 72) return 'La contraseña no puede superar 72 caracteres.';
        if (!preg_match('/[A-Za-zÁÉÍÓÚÑáéíóúñ]/u', $password) || !preg_match('/\d/', $password)) return 'La contraseña debe combinar letras y números.';
        if ($password !== $confirmacion) return 'La confirmación no coincide con la contraseña.';
        return null;
    }
}
