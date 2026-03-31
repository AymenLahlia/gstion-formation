<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Admin      = 'admin';
    case Formateur  = 'formateur';
    case Participant = 'participant';

    public function label(): string
    {
        return match($this) {
            Role::SuperAdmin  => 'Super Admin',
            Role::Admin       => 'Admin',
            Role::Formateur   => 'Formateur',
            Role::Participant => 'Participant',
        };
    }
}
