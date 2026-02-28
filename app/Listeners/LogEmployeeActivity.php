<?php

namespace App\Listeners;

use App\Events\EmployeeCreated;
use App\Events\EmployeeDeleted;
use App\Events\EmployeeUpdated;
use Illuminate\Support\Facades\Log;

class LogEmployeeActivity
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the employee created event.
     */
    public function handle(EmployeeCreated $event): void
    {
        Log::info('Employee created', [
            'employee_id' => $event->employee->id,
            'employee_name' => $event->employee->full_name,
            'email' => $event->employee->email,
            'position' => $event->employee->position,
        ]);
    }

    /**
     * Handle the employee updated event.
     */
    public function updated(EmployeeUpdated $event): void
    {
        Log::info('Employee updated', [
            'employee_id' => $event->employee->id,
            'employee_name' => $event->employee->full_name,
            'changes' => $event->changes,
        ]);
    }

    /**
     * Handle the employee deleted event.
     */
    public function deleted(EmployeeDeleted $event): void
    {
        Log::info('Employee deleted', [
            'employee_id' => $event->employee->id,
            'employee_name' => $event->employee->full_name,
            'was_soft_deleted' => true,
        ]);
    }
}
