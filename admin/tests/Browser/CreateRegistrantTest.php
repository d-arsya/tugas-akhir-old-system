<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CreateRegistrantTest extends DuskTestCase
{
    use DatabaseMigrations;

    /**
     * Create registrant test.
     *
     * @test
     */
    public function create_registrant()
    {
        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs(1)
                ->visit('/registrant/create/personal')
                ->type('text', 'Muhammad Yulianto')
                ->scrollIntoView(".tbr_wizard_footer")
                ->press('Selanjutnya')
                ->waitUntilMissingText('Memproses')
                ->assertSee('Kolom kode pos wajib untuk diisi.');
        });
    }
}
