<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;
        protected $fillable = [
        'user_id',
        'contact_email',
        'contact_phone',
        'date_of_birth',
        'gender',
        'country',
        'comments',
    ];
    public function files()
{
    return $this->hasMany(ApplicationFile::class);
}
    public function user()
    {
        return $this->belongsTo(User::class);
    }



}
