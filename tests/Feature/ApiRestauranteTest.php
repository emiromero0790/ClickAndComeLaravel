<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Restaurante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Laravel\Sanctum\Sanctum;

class ApiRestauranteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Permission::firstOrCreate(['name' => 'ver_restaurantes']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'cliente']);
    }

    /**
     * Test Case 1: Obtener lista de restaurantes (Público)
     * CAMBIADO A CREACIÓN MANUAL
     */
    public function test_api_obtener_lista_restaurantes(): void
    {
        Restaurante::create([
            'nombre' => 'R1',
            'ciudad' => 'M',
            'direccion' => 'D',
            'tipo_comida' => 'T',
            'fecha_creacion' => now(),
            'activo' => true
        ]);

        Restaurante::create([
            'nombre' => 'R2',
            'ciudad' => 'M',
            'direccion' => 'D',
            'tipo_comida' => 'T',
            'fecha_creacion' => now(),
            'activo' => true
        ]);

        $response = $this->getJson('/api/restaurantes');

        $response->assertStatus(200);
        $response->assertJsonCount(2);
    }

    /**
     * Test Case 2: Admin puede crear restaurante vía API
     * Verifica que un POST autenticado cree el recurso y devuelva 201.
     */
    public function test_api_admin_crea_restaurante(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        Sanctum::actingAs($admin, ['*']);

        $datos = [
            'nombre' => 'API Burger',
            'tipo_comida' => 'Hamburguesas',
            'ciudad' => 'Morelia',
            'direccion' => 'Centro',
            'telefono' => '123456',
            'rango_precio' => '$$',
            'imagen_url' => 'img.jpg',
            'activo' => true
        ];

        $response = $this->postJson('/api/restaurantes', $datos);
        $response->assertStatus(201);
        $response->assertJsonFragment(['nombre' => 'API Burger']);
        $this->assertDatabaseHas('restaurantes', ['nombre' => 'API Burger']);
    }

    /**
     * Test Case 3: Validación de API (Datos Faltantes)
     *
     */
    public function test_api_valida_datos_incorrectos(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        Sanctum::actingAs($admin, ['*']);
        $response = $this->postJson('/api/restaurantes', []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['nombre', 'tipo_comida']);
    }

    /**
     * Test Case 4: Seguridad (Cliente no puede borrar)
     * Verifica que un usuario sin rol admin reciba un 403 Forbidden.
     */
    public function test_api_cliente_no_puede_eliminar_restaurante(): void
    {
        $cliente = User::factory()->create();
        $cliente->assignRole('cliente');

        Sanctum::actingAs($cliente, ['*']);

        $restaurante = Restaurante::create([
            'nombre' => 'Restaurante Test',
            'ciudad' => 'Morelia',
            'direccion' => 'Calle 1',
            'tipo_comida' => 'X',
            'fecha_creacion' => now()
        ]);

        $response = $this->deleteJson("/api/restaurantes/{$restaurante->id_restaurante}");
        $response->assertStatus(403);
        $this->assertDatabaseHas('restaurantes', ['id_restaurante' => $restaurante->id_restaurante]);
    }
}
