<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    // الأعمدة المسموح بالكتابة فيها
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'birthday',
        'gender',
        'street_address',
        'city',
        'state',
        'postal_code',
        'country',
        'locale',
    ];

    // العلاقة مع User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
