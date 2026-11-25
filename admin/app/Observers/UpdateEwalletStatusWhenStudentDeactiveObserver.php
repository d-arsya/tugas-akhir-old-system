<?php

namespace App\Observers;

use App\Models\Student;

class UpdateEwalletStatusWhenStudentDeactiveObserver
{
    /**
     * Handle the Student "updated" event.
     *
     * @param Student $student
     * @return void
     */
    public function updated(Student $student)
    {
        if($student->is_blocked == 1) {
            $student->ewallet()->update([
                'is_active' => 0,
            ]);
        } else if($student->is_blocked == 0){
            $student->ewallet()->update([
                'is_active' => 1,
            ]);
        }
    }
}
