<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Results extends Model
{
    //
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'results';
    protected $guarded = ['id'];

    public function races() {
        return $this->belongsTo(Races::class, 'race_id');
    }
}
