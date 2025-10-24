<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'phone',
        'role',
        'join_date',
        // 'message',
        'status',
    ];
    protected $casts = [
        'join_date' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getMember()
    {
        return $this->hasMany(Member::class);
    }
}
