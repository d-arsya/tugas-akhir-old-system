<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\SettingForm;
use Illuminate\Support\Str;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ImportTemplateTest extends TestCase
{
    use DataHelper, Superadmin, RefreshDatabase;

    /**
     * @dataProvider idDataProvider
     */
    public function test_form_setting_status_working($id_label, $id_status)
    {
        $this->check_import_template_column_hidden($id_label, $id_status);
        $this->check_import_template_column_show($id_label, $id_status);
    }

    /**
     * Update form setting
     *
     * @param  mixed $id
     * @return void
     */
    protected function update_form_setting($id, string $status)
    {
        $setting_forms = SettingForm::find($id);
        $setting_forms->update([
            'status' => $status,
            'visibility' => $status
        ]);
    }

    /**
     * @param  mixed $id_label
     * @param  mixed $id_status
     * @return void
     */
    protected function check_import_template_column_hidden($id_label, $id_status) {
        $this->update_form_setting($id_status, '0');

        $response = $this->actingAs($this->superadmin())->get(route('dev.registrant-import-template'));

        $column_name = $this->settingForms()->firstWhere('id', $id_label)->default;

        $response->assertDontSee("<b>" . Str::upper($column_name) .  "</b>", FALSE);
    }

    /**
     * @param  mixed $id_label
     * @param  mixed $id_status
     * @return void
     */
    protected function check_import_template_column_show($id_label, $id_status) {
        $this->update_form_setting($id_status, '1');

        $response = $this->actingAs($this->superadmin())->get(route('dev.registrant-import-template'));

        $column_name = $this->settingForms()->firstWhere('id', $id_label)->default;

        $response->assertSee("<b>" . Str::upper($column_name) .  "</b>", FALSE);
    }
}
