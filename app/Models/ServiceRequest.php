<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    public const STATUSES = ['new' => 'New', 'in_review' => 'In review', 'scheduled' => 'Scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];

    protected $guarded = ['id'];

    // Stored encrypted. Keep APP_KEY safe: without it these cannot be read.
    protected function casts(): array
    {
        return ['message' => 'encrypted', 'admin_notes' => 'encrypted'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function logs()
    {
        return $this->hasMany(ActivityLog::class, 'subject_id')->where('subject_type', 'ServiceRequest')->latest('id');
    }
}
