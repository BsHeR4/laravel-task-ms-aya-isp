<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\TaskController;

/*
|--------------------------------------------------------------------------
| Task Management - API V1 Routes
|--------------------------------------------------------------------------
| File Path: routes/V1/Task.php
| Controller: TaskController
| Purpose: Handles all task-related CRUD operations, ownership scoping, and caching logic.
| Included in: routes/api.php
|--------------------------------------------------------------------------
*/

Route::prefix('v1/tasks')->group(function () {

    /**
     * @name 1. List Tasks
     * @path GET /api/v1/tasks
     * * @query_params:
     * - @param page (int): Pagination page number (default: 1).
     * - @param per_page (int): Items per page (default: 5).
     * - @param search (string): Partial match search on task title.
     * - @param status (string): Exact status match from TaskStatus enum.
     * * @features: Tagged Caching (Redis 'tasks'), UserOwnershipScope, Policy Authorization, Normalized Cache Keys.
     */
    Route::get('/', [TaskController::class, 'index']);

    /**
     * @name 2. Store New Task
     * @path POST /api/v1/tasks
     * * @body_payload (StoreTaskRequest):
     * - title (string/required/max:255): The title of the task.
     * - description (string/nullable/max:500): Detailed description of the task.
     * - status (string/nullable/enum): Task status value from TaskStatus::all().
     * * @features: Policy Authorization, Auto User Ownership Assignment, Cache Invalidation via AutoFlushCache.
     */
    Route::post('/', [TaskController::class, 'store']);

    /**
     * @name 3. Get Task Details
     * @path GET /api/v1/tasks/{id}
     * * @url_params:
     * - id (int): The unique identifier of the task.
     * * @features: Individual & Global Tagged Cache ('tasks', 'task_{id}'), UserOwnershipScope, Policy Authorization.
     */
    Route::get('/{id}', [TaskController::class, 'show']);

    /**
     * @name 4. Update Task
     * @path PUT /api/v1/tasks/{task}
     * * @url_params:
     * - task (Task): Route model bound Task instance.
     * * @body_payload (UpdateTaskRequest):
     * - @param title (string/sometimes/max:255): Updated task title.
     * - @param description (string/nullable/max:500): Updated task description.
     * - @param status (string/sometimes/enum): Updated status from TaskStatus::all().
     * * @description Updates record in TaskService, refreshes model, and triggers
     * AutoFlushCache trait to purge 'tasks' and 'task_{id}' cache tags.
     */
    Route::put('/{task}', [TaskController::class, 'update']);

    /**
     * @name 5. Delete Task
     * @path DELETE /api/v1/tasks/{task}
     * * @url_params:
     * - task (Task): Route model bound Task instance.
     * * @description Deletes the task record via TaskService and triggers
     * immediate cache flush via AutoFlushCache trait.
     */
    Route::delete('/{task}', [TaskController::class, 'destroy']);
});