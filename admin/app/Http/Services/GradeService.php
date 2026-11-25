<?php

namespace App\Http\Services;

class GradeService
{
    /**
     * Membuat tombol aksi untuk datatable.
     *
     * @param  mixed $grade
     * @param  string $editUrl
     * @param  string $deleteUrl
     * @param  string $datatable
     * @return string
     */
    public static function createActionButtons($grade, string $editUrl, string $deleteUrl, string $datatable = 'datatable'): string
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $destroyIcon = url('/assets/svg/icons/data_destroy.svg');

        $actions = "<div class=\"actions\">
                <a
                    href=\"edit-modal-level\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"editData(event, '#edit-modal-grade'," . "'" . $editUrl . "'" . "," . $grade->id . ")\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
                <a
                    href=\"modaDelete\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"deleteData(event, " . $grade->id . ", '" . $deleteUrl . "', '$datatable')\">
                    <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
                </a>
            </div>";

        return $actions;
    }
}
