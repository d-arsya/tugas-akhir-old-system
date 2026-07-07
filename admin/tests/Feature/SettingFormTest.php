<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\SettingForm;
use Illuminate\Support\Str;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SettingFormTest extends TestCase
{
    use DataHelper, Superadmin, RefreshDatabase;

    /**
     * @dataProvider idDataProvider
     */
    public function test_disable_all_personal_data($id_label, $id_status)
    {
        $response = $this->actingAs($this->superadmin())->json('PATCH', route('setting.form.update', $id_status), [
            'status' => 0,
            'visibility' => 0
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('setting_forms', [
            'id' => $id_status,
            'status' => 0,
            'visibility' => 0
        ]);
    }

    /**
     * @dataProvider idDataProvider
     */
    public function test_enable_all_personal_data($id_label, $id_status)
    {
        $response = $this->actingAs($this->superadmin())->json('PATCH', route('setting.form.update', $id_status), [
            'status' => 1,
            'visibility' => 1
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('setting_forms', [
            'id' => $id_status,
            'status' => 1,
            'visibility' => 1
        ]);
    }

    /**
     * @test
     */
    public function disable_random_personal_data()
    {
        $id_status = $this->idDataProvider()[rand(1, 54)];

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('setting.form.update', $id_status), [
            'status' => 0,
            'visibility' => 0
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('setting_forms', [
            'id' => $id_status,
            'status' => 0,
            'visibility' => 0
        ]);
    }

    /**
     * @test
     */
    public function enable_random_personal_data()
    {
        $id_status = $this->idDataProvider()[rand(1, 54)];

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('setting.form.update', $id_status), [
            'status' => 1,
            'visibility' => 1
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('setting_forms', [
            'id' => $id_status,
            'status' => 1,
            'visibility' => 1
        ]);
    }
}
