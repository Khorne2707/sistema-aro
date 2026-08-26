<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class TeamPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Team $team): bool
    {
        return $user->belongsToTeam($team);
    }

    /**
     * Determine whether the user can create models. Ojo: no evalúa $user (el
     * dueño de la empresa nueva, cuando esto lo dispara App\Livewire\Admin\CreateCompany
     * vía Gate::forUser($owner)) sino a quien de verdad está haciendo la acción — solo el
     * administrador de la plataforma puede crear empresas nuevas, un cliente no puede
     * autoservirse una empresa extra desde "Crear Nueva Empresa".
     */
    public function create(User $user): bool
    {
        return (bool) Auth::user()?->is_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Team $team): bool
    {
        return $user->ownsTeam($team);
    }

    /**
     * Determine whether the user can add team members.
     */
    public function addTeamMember(User $user, Team $team): bool
    {
        return $user->ownsTeam($team);
    }

    /**
     * Determine whether the user can update team member permissions.
     */
    public function updateTeamMember(User $user, Team $team): bool
    {
        return $user->ownsTeam($team);
    }

    /**
     * Determine whether the user can remove team members.
     */
    public function removeTeamMember(User $user, Team $team): bool
    {
        return $user->ownsTeam($team);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Team $team): bool
    {
        return $user->ownsTeam($team);
    }

    /**
     * Determine whether the user can manage team-wide configuration: eliminar
     * registros, editar Empleados Digitales/Mensajes Automáticos, conectar
     * integraciones (Meta Ads), y ver Reportes. Dueño del team o rol "Gerente".
     */
    public function manage(User $user, Team $team): bool
    {
        return $user->ownsTeam($team) || $user->hasTeamPermission($team, 'delete');
    }
}
