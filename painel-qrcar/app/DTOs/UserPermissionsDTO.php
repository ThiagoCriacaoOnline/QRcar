<?php

namespace App\DTOs;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserPermissionsDTO
{
    // Propriedade para armazenar as permissões
    public array $permissions;

    // Construtor para definir as permissões ao instanciar o objeto
    public function __construct()
    {
        // dd(Auth::user()->permissionRoles);
        $this->permissions = Auth::user()->role != null ? Auth::user()->role->permissions->pluck('name')->toArray() : [];
    }

    // Método para retornar as permissões
    public function getPermissions(): array
    {
        return $this->permissions;
    }

    // Método para verificar se o usuário possui uma permissão específica
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions);
    }
}
