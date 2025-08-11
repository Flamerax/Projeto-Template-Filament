<?php
namespace App\Enums;

enum UserType: string
{
    case ADMIN = 'Admin';
    case USUARIO = 'Usuário';
    case MODERADOR = 'Moderador';
    case CLIENTE = 'Cliente';
}
