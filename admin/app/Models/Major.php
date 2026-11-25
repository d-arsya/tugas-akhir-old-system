<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Relasi one to one dengan level
     *
     * @return mixed
     */
    public function level()
    {
        return $this->hasOne(Level::class, 'id', 'level_id')->withDefault();
    }
}
