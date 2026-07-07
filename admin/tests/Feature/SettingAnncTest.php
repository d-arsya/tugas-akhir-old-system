<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\Support\Superadmin;
use Tests\TestCase;

class SettingAnncTest extends TestCase
{
    use RefreshDatabase, Superadmin;

    /**
     * @test
     */
    public function update_setting_annc()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'success_desc' => 'roja',
            'failed_desc' => 'roja',
            'failed_indent_test_desc' => 'roja',
            'date_start' => '06/07/1997',
            'date_end' => '06/05/1998',
            'information' => 'roja',
        ]);

        $response->assertOk();
    }

    /**
     * @test
     */
    public function update_cannot_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'success_desc' => '',
            'failed_desc' => '',
            'failed_indent_test_desc' => '',
            'date_start' => '',
            'date_end' => '',
            'information' => '',
        ]);

        $response->assertStatus(422);
    }

    /**
     * @test
     */
    public function success_desc_cannot_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'success_desc' => '',
        ]);

        $response->assertSeeText('Kolom teks diterima wajib untuk diisi.');
    }

    /**
     * @test
     */
    public function success_desc_must_string()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'success_desc' => 123,
        ]);

        $response->assertSeeText('Teks diterima harus berupa string.');
    }

    /**
     * @test
     */
    public function failed_desc_cannot_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'failed_desc' => '',
        ]);

        $response->assertSeeText('Kolom teks tidak diterima wajib untuk diisi.');
    }

    /**
     * @test
     */
    public function failed_desc_must_string()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'failed_desc' => 123,
        ]);

        $response->assertSeeText('Teks tidak diterima harus berupa string.');
    }

    /**
     * @test
     */
    public function failed_indent_test_desc_cannot_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'failed_indent_test_desc' => '',
        ]);

        $response->assertSeeText('Kolom tes indent tidak diterima wajib untuk diisi.');
    }

    /**
     * @test
     */
    public function failed_indent_test_desc_must_string()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'failed_indent_test_desc' => 123,
        ]);

        $response->assertSeeText('Tes indent tidak diterima harus berupa string.');
    }

    /**
     * @test
     */
    public function date_start_cannot_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'date_start' => '',
        ]);

        $response->assertSeeText('Kolom tanggal daftar ulang wajib untuk diisi.');
    }

    /**
     * @test
     */
    public function date_start_must_string()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'date_start' => 123,
        ]);

        $response->assertSeeText('Tanggal daftar ulang harus berupa string.');
    }

    /**
     * @test
     */
    public function date_end_cannot_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'date_end' => '',
        ]);

        $response->assertSeeText('Kolom tanggal daftar ulang wajib untuk diisi.');
    }

    /**
     * @test
     */
    public function date_end_must_string()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'date_end' => 123,
        ]);

        $response->assertSeeText('Tanggal daftar ulang harus berupa string.');
    }

    /**
     * @test
     */
    public function information_cannot_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'information' => '',
        ]);

        $response->assertSeeText('Kolom berkas untuk daftar ulang wajib untuk diisi.');
    }

    /**
     * @test
     */
    public function information_must_string()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'information' => 123,
        ]);

        $response->assertSeeText('Berkas untuk daftar ulang harus berupa string.');
    }

    /**
     * @test
     */
    public function additional_information_can_empty()
    {
        $user = $this->superadmin();

        $this->actingAs($user);

        $response = $this->json('patch', '/setting/announcement/1', [
            'success_desc' => 'roja',
            'failed_desc' => 'roja',
            'failed_indent_test_desc' => 'roja',
            'date_start' => '06/07/1997',
            'date_end' => '06/05/1998',
            'information' => 'roja',
            'additional_information' => ''
        ]);

        $response->assertOk();
    }
}
