<?php

namespace App\Http\Traits\Requests;

use App\Models\Member;
use Illuminate\Support\Facades\Log;

/**
 *  Method pembantu yang berkaitan dengan manipulasi session
 */
trait SessionHandling
{
    /**
     * Update session invalid-registrant saat submit ke step berikutnya
     *
     * @return void
     */
    protected function updateSessionData()
    {
        $collection = collect(session('invalid-registrant')->toArray());
        $updated_data = $collection->replace($this->all())->toArray();
        session(['invalid-registrant' => new Member($updated_data)]);
    }
}