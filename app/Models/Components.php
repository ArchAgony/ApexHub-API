<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Components extends Model
{
    //
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'components';
    protected $guarded = ['id'];

    public function cars() {
        return $this->belongsTo(Cars::class, 'car_id');
    }
}
