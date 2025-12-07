<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Restaurante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class AdminRestauranteTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    /**
     *
     */
    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin']);

        $this->admin = User::factory()->create([
            'nombre' => 'Admin Test',
            'email' => 'admin@test.com',
        ]);
        $this->admin->assignRole('admin');
    }

    /**
     * Test 1: Crear un nuevo restaurante
     *
     *
     *
     */
    public function test_admin_puede_crear_restaurante(): void
    {
        $datosRestaurante = [
            'nombre' => 'Casa Michoacana Gourmet',
            'ciudad' => 'Morelia',
            'direccion' => 'Calz. Real de Morelia #245, Col. Centro Histórico',
            'telefono' => '4435552233',
            'descripcion' => 'Restaurante de cocina michoacana contemporánea, con ambiente acogedor y vista al centro histórico.',
            'tipo_comida' => 'Cocina michoacana',
            'rango_precio' => '$$ - $$$',
            'calificacion_promedio' => 4.7,
            'imagen_url' => 'images/restaurantes/casa-michoacana-gourmet.jpg',
            'activo' => 1,
            'incluir_en_auto_seleccion' => 1,
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.restaurantes.store'), $datosRestaurante);

        $response->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('restaurantes', [
            'nombre' => 'Casa Michoacana Gourmet',
            'ciudad' => 'Morelia',
            'tipo_comida' => 'Cocina michoacana',
        ]);
    }

    /**
     * Test 2: Editar un restaurante existente
     *
     *
     *
     */
    public function test_admin_puede_editar_restaurante(): void
    {
        $restaurante = Restaurante::create([
            'nombre' => 'Restaurante Original',
            'ciudad' => 'Morelia',
            'direccion' => 'Calle Vieja #100',
            'tipo_comida' => 'Italiana',
            'rango_precio' => '$',
            'imagen_url' => 'images/restaurantes/original.jpg',
            'activo' => true,
        ]);

        $datosActualizados = [
            'nombre' => 'Restaurante Actualizado',
            'ciudad' => 'Pátzcuaro',
            'direccion' => 'Calle Nueva #200',
            'telefono' => '4439876543',
            'descripcion' => 'Descripción actualizada del restaurante',
            'tipo_comida' => 'Mexicana',
            'rango_precio' => '$$$',
            'calificacion_promedio' => 4.8,
            'imagen_url' => 'images/restaurantes/actualizado.jpg',
            'activo' => 1,
            'incluir_en_auto_seleccion' => 1,
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.restaurantes.update', $restaurante->id_restaurante), $datosActualizados);

        $response->assertRedirect();

        $restaurante->refresh();

        $this->assertEquals('Restaurante Actualizado', $restaurante->nombre);
        $this->assertEquals('Pátzcuaro', $restaurante->ciudad);
        $this->assertEquals('Mexicana', $restaurante->tipo_comida);
        $this->assertEquals('$$$', $restaurante->rango_precio);
    }

    /**
     * Test 3: Desactivar/Activar un restaurante
     *
     *
     *
     */
    public function test_admin_puede_desactivar_restaurante(): void
    {
        $restaurante = Restaurante::create([
            'nombre' => 'Restaurante Activo',
            'ciudad' => 'Morelia',
            'direccion' => 'Calle Test #123',
            'tipo_comida' => 'Mariscos',
            'rango_precio' => '$$',
            'imagen_url' => 'images/restaurantes/activo.jpg',
            'activo' => true,
        ]);

        $this->assertTrue($restaurante->activo);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.restaurantes.toggleActivo', $restaurante->id_restaurante));

        $response->assertRedirect(route('admin.dashboard'));

        $restaurante->refresh();
        $this->assertFalse((bool) $restaurante->activo);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.restaurantes.toggleActivo', $restaurante->id_restaurante));

        $restaurante->refresh();
        $this->assertTrue((bool) $restaurante->activo);
    }

    /**
     * Test 4: Buscar restaurantes
     *
     *
     *
     */
    public function test_admin_puede_buscar_restaurantes(): void
    {

        Restaurante::create([
            'nombre' => 'Tacos El Güero',
            'ciudad' => 'Morelia',
            'direccion' => 'Calle 1',
            'tipo_comida' => 'Mexicana',
            'rango_precio' => '$',
            'imagen_url' => 'images/1.jpg',
            'activo' => true,
        ]);

        Restaurante::create([
            'nombre' => 'Pizza Roma',
            'ciudad' => 'Pátzcuaro',
            'direccion' => 'Calle 2',
            'tipo_comida' => 'Italiana',
            'rango_precio' => '$$',
            'imagen_url' => 'images/2.jpg',
            'activo' => true,
        ]);

        Restaurante::create([
            'nombre' => 'Sushi Morelia',
            'ciudad' => 'Morelia',
            'direccion' => 'Calle 3',
            'tipo_comida' => 'Japonesa',
            'rango_precio' => '$$$',
            'imagen_url' => 'images/3.jpg',
            'activo' => true,
        ]);

        $resultadosPorNombre = Restaurante::where('nombre', 'LIKE', '%Tacos%')->get();
        $this->assertCount(1, $resultadosPorNombre);
        $this->assertEquals('Tacos El Güero', $resultadosPorNombre->first()->nombre);

        $resultadosPorCiudad = Restaurante::where('ciudad', 'Morelia')->get();
        $this->assertCount(2, $resultadosPorCiudad);

        $resultadosPorTipo = Restaurante::where('tipo_comida', 'Italiana')->get();
        $this->assertCount(1, $resultadosPorTipo);
        $this->assertEquals('Pizza Roma', $resultadosPorTipo->first()->nombre);

        $resultadosCombinados = Restaurante::where('nombre', 'LIKE', '%Morelia%')
            ->orWhere('ciudad', 'LIKE', '%Morelia%')
            ->get();
        $this->assertCount(2, $resultadosCombinados);

        $sinResultados = Restaurante::where('nombre', 'LIKE', '%NoExiste%')->get();
        $this->assertCount(0, $sinResultados);
    }

    public function test_usuario_no_admin_no_puede_crear_restaurante(): void
    {
        Role::firstOrCreate(['name' => 'cliente']);

        $cliente = User::factory()->create([
            'nombre' => 'Cliente Test',
            'email' => 'cliente@test.com',
        ]);
        $cliente->assignRole('cliente');

        $datosRestaurante = [
            'nombre' => 'Restaurante No Autorizado',
            'ciudad' => 'Morelia',
            'direccion' => 'Calle Test',
            'tipo_comida' => 'Mexicana',
            'rango_precio' => '$',
            'imagen_url' => 'images/test.jpg',
        ];

        $response = $this->actingAs($cliente)
            ->post(route('admin.restaurantes.store'), $datosRestaurante);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('restaurantes', [
            'nombre' => 'Restaurante No Autorizado',
        ]);
    }
}

