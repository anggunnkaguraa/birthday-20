<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapsuleMessage extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'sender_name',
        'relation',
        'message',
        'is_time_locked',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_time_locked' => 'boolean',
        ];
    }
}
