<?php

namespace App\Http\Services;

class LevelService
{
    /**
     * Mengambil status jenjang
     *
     * @param  mixed $order
     * @return string
     */
    public static function getLevelStatus($status): string
    {
        if ($status === 'show') {
            return "<span class='tbr_label tbr_label-success'>Ditampilkan</span>";
        }

        if ($status === 'hide') {
            return "<span class='tbr_label tbr_label-danger text-truncate'>Tidak Ditampilkan</span>";
        }

        return "";
    }

    /**
     * Membuat tombol action
     *
     * @param  mixed $model
     * @param  string $editUrl
     * @param  string $deleteUrl
     *
     * @return string
     */
    public static function delegateAction($model, string $editUrl, string $deleteUrl)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $destroyIcon = url('/assets/svg/icons/data_destroy.svg');
        $deleteUrl = route('level.showDestroy', $model->id);

        if ($model->majors->count()) {
            $deleteUrl = route('level.showDelegateMajor', $model->id);
        } else if ($model->grades->count()) {
            $deleteUrl = route('level.showDelegateGrade', $model->id);
        } else if ($model->registrants->count()) {
            $deleteUrl = route('level.showDelegateRegistrant', $model->id);
        } else if ($model->studentGrades->count()) {
            $deleteUrl = route('level.showDelegateAlumniForm', $model->id);
        }

        return
        "<div class=\"actions\">
            <a
                href=\"edit-modal-level\"
                class=\"modal-with-zoom-anim ws-normal\"
                onClick=\"editData(event, '#edit-modal-level'," . "'" . $editUrl . "'" . "," . $model->id . ")\">
                <img src=\"".$detailIcon."\" alt=\"Detail\" >
            </a>
            <a
                href=\"{$deleteUrl}\"
                class=\"modal-with-zoom-anim ws-normal\">
                <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
            </a>
        </div>";
    }
}