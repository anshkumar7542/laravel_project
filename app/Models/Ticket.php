<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // Unit I + VI: Eloquent model for the tickets table.
    protected $fillable = ['user_id', 'product', 'subject', 'message', 'priority', 'status'];

    public function user()
    {
        // Unit I: Ticket belongs to the customer who opened it.
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        // Unit I: Threaded replies are separated into their own model/table.
        return $this->hasMany(TicketReply::class)->oldest();
    }
}
