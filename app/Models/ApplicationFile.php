<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationFile extends Model
{
    use HasFactory;
        protected $fillable = [
        'application_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
    ];
        public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
