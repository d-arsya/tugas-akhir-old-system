<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registrant extends Model
{
    use HasFactory;

    /**
     * Attribut yang tidak boleh mass assignment
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Nama table
     *
     * @var string
     */
    protected $table = 'registrants';

    /**
     * Get the post's image.
     */
    public function personal()
    {
        return $this->morphOne(Personal::class, 'personalable');
    }

    /**
     * Get the post's image.
     */
    public function identity()
    {
        return $this->morphOne(Identity::class, 'identitiable');
    }

    /**
     * Get the post's image.
     */
    public function family()
    {
        return $this->morphOne(Family::class, 'familiable');
    }

    /**
     * Get the post's image.
     */
    public function guardian()
    {
        return $this->morphOne(Guardian::class, 'guardianable');
    }

    /**
     * Get the post's image.
     */
    public function attachment()
    {
        return $this->morphOne(Attachment::class, 'attachmentable');
    }

     /**
     * Get the post's image.
     */
    public function diseases()
    {
        return $this->morphMany(DiseaseHistory::class, 'diseaseable');
    }

}
