<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Subscriber extends Model
{
    use Notifiable;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['confirmed_at' => 'datetime', 'unsubscribed_at' => 'datetime'];
    }

    public function getStatusAttribute(): string
    {
        return $this->unsubscribed_at ? 'Unsubscribed' : ($this->confirmed_at ? 'Confirmed' : 'Pending');
    }
}
