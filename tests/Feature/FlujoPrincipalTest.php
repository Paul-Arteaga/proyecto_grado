<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlujoPrincipalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoSeeder::class);
    }

    public function test_la_portada_muestra_el_login(): void
    {
        $this->get('/')->assertOk()->assertSee('Iniciar Sesión');
    }

    public function test_el_admin_inicia_sesion_y_entra_al_panel(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect(route('mostrar.index'));
        $this->assertAuthenticated();
    }

    public function test_credenciales_incorrectas_no_inician_sesion(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'mala']);
        $this->assertGuest();
    }

    public function test_las_rutas_privadas_piden_sesion(): void
    {
        $this->get('/reservas')->assertRedirect();
    }

    public function test_el_admin_ve_los_modulos_principales(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123']);
        foreach (['/index', '/disponibilidad', '/reservas', '/devolucion', '/mantenimiento', '/categoria', '/tarifa', '/accesorio', '/clientes', '/rol', '/contrato', '/pago'] as $ruta) {
            $this->get($ruta)->assertOk();
        }
        $this->get('/disponibilidad')->assertSee('Toyota')->assertSee('Hilux');
        $this->get('/reservas')->assertSee('Corolla');
    }
}
