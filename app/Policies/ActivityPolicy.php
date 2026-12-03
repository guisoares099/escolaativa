<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ActivityPolicy
{
    public function update(User $user, Activity $activity): Response
    {
        if (!$user->isAdmin()) {
            return Response::deny('Acesso negado: apenas professores podem gerir atividades.');
        }

        return $activity->user_id === $user->id
            ? Response::allow()
            : Response::deny('Acesso negado: só o professor que criou esta atividade a pode editar.');
    }

    public function delete(User $user, Activity $activity): Response
    {
        return $this->update($user, $activity);
    }
}