<?php

namespace App\Models;

use App\Enums\TaskStatus;
use App\Models\Scopes\UserOwnershipScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'description', 'status', 'user_id'])]
class Task extends Model
{

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
        ];
    }

    /**
     * Get the user that this task belongs to.
     *
     * Relationship: Many-to-One.
     *
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The "booted" method of the model.
     *
     * This is the standard place to register Global Scopes or Model Observers.
     *
     * @return void
     */
    protected static function booted()
    {
        // Register the UserOwnershipScope.
        // Effect: All queries (Task::all(), Task::where...) will automatically
        // get user's records unless disabled manually.
        static::addGlobalScope(new UserOwnershipScope);
    }
}
