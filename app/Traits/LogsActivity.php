<?php

namespace App\Traits;

use App\Models\Log;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->logActivity('created');
        });

        static::updating(function ($model) {
            $model->logActivity('updated');
        });

        static::deleted(function ($model) {
            $model->logActivity('deleted');
        });
    }

    protected function logActivity($event)
    {
        // Skip if no significant changes
        if ($event === 'updated' && empty($this->getDirty())) {
            return;
        }

        // Create description based on the event type
        if ($event === 'created') {
            $description = "Created a new " . class_basename($this);
        } else {
            // Get only the changed attributes for update
            $changes = $this->getDirty();
            $original = $this->getOriginal();

            $changesArray = [];
            foreach ($changes as $key => $value) {
                $oldValue = $original[$key] ?? null;
                $changesArray[] = "$key from '$oldValue' to '$value'";
            }

            // Build the description string for updates
            $description = ucfirst($event) . " " . class_basename($this) . "'s information " . implode(", ", $changesArray);
        }

        // Limit the description to 255 characters
        $description = substr($description, 0, 255);

        // Check if a log entry with the same user, action, and description already exists
        $existingLog = Log::where([
            ['user_id', Auth::id()],
            ['action', $event],
            ['description', $description],
        ])->first();

        // If no such log entry exists, create a new one
        if (!$existingLog) {
            Log::create([
                'user_id' => Auth::id(),
                'action' => $event,
                'description' => $description,
            ]);
        }
    }
}
