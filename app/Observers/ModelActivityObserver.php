<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ModelActivityNotification;

class ModelActivityObserver
{
    /**
     * Handle the model "created" event.
     */
    public function created(Model $model): void
    {
        $this->notify($model, 'created');
    }

    /**
     * Handle the model "updated" event.
     */
    public function updated(Model $model): void
    {
        $this->notify($model, 'updated');
    }

    /**
     * Handle the model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        $this->notify($model, 'deleted');
    }

    protected function notify(Model $model, string $action): void
    {
        $user = Auth::user();

        // Only notify if there is an authenticated user
        if (!$user) {
            return;
        }

        $modelName = class_basename($model);
        $title = "{$modelName} " . ucfirst($action);
        $message = "A {$modelName} was {$action} successfully.";

        // Customize message for specific models if needed
        if ($model instanceof \App\Models\Team) {
            $message = "Team '{$model->name}' was {$action}.";
        } elseif ($model instanceof \App\Models\TeamInvitation) {
            $message = "Invitation for '{$model->email}' was {$action}.";
        }

        $user->notify(new ModelActivityNotification($title, $message));
    }
}
