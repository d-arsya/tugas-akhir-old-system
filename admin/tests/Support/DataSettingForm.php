<?php

namespace Tests\Support;

use Tests\TestCase;

trait DataSettingFrom
{
    /**
     * Id label dan status kolom pada form setting personal data
     *
     * @return array
     */
    public function idPersonalData()
    {
        if ($this instanceof TestCase) {
            $this->setUp();
        }

        $data = [];
        $setting_forms = $this->settingForms();

        foreach ($setting_forms->where('group', 'personal data')->pluck('id')->toArray() as $key => $id) {
            $data[] = [$id, $id];
        }

        return $data;
    }
}
