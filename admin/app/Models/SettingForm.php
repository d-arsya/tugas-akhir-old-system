<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingForm extends Model
{
    use HasFactory;

    /**
     * Attribut yang tidak boleh mass assigment
     *
     * @var array
     */
    protected $guarded = [];
}
