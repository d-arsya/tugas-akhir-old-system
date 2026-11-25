<?php

namespace Tests\Support;

use Tests\TestCase;

/**
 * Datatables Test Trait
 */
trait DatatableTest
{
    /**
     * Mengetes route pengambilan data untuk datatable
     *
     * @param  string $route
     * @return void
     */
    public function datatable_test($route)
    {
        if ($this instanceof TestCase && method_exists($this, 'superadmin')) {
            $response = $this->actingAs($this->superadmin())->get($route);

            $response->assertOk();
            $this->assertArrayHasKey('data', (array) json_decode($response->content()));
        }
    }
}
