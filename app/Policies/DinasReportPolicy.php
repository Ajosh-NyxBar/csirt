<?php

namespace App\Policies;

use App\Models\DinasReport;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DinasReportPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DinasReport  $dinasReport
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, DinasReport $dinasReport)
    {
        // Super admin dapat melihat semua laporan
        if ($user->is_superadmin) {
            return true;
        }
        
        // Admin sesuai bidang dapat melihat laporan bidangnya
        if ($user->is_admin && $user->admin_role_id) {
            $adminRole = \App\Models\AdminRole::find($user->admin_role_id);
            return $dinasReport->field_type === $adminRole->name;
        }
        
        // User dapat melihat laporan mereka sendiri
        return $dinasReport->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DinasReport  $dinasReport
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, DinasReport $dinasReport)
    {
        // Super admin dapat update semua laporan
        if ($user->is_superadmin) {
            return true;
        }
        
        // Admin sesuai bidang dapat update laporan bidangnya
        if ($user->is_admin && $user->admin_role_id) {
            $adminRole = \App\Models\AdminRole::find($user->admin_role_id);
            return $dinasReport->field_type === $adminRole->name;
        }
        
        // User biasa tidak dapat update status
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DinasReport  $dinasReport
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, DinasReport $dinasReport)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DinasReport  $dinasReport
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, DinasReport $dinasReport)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DinasReport  $dinasReport
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, DinasReport $dinasReport)
    {
        //
    }
}
