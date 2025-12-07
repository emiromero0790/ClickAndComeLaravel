<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RestaurantesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('restaurantes')->delete();

        DB::table('restaurantes')->insert([
            [
                'nombre' => 'Sirloin Stockade Morelia ',
                'direccion' => 'Plaza La Huerta, Calz. La Huerta 2555',
                'telefono' => '1234567890',
                'imagen_url' => 'images/dest-b9152aee0af52e543acf57d1753a6f2fb7b815d0-f3DoePv4Vs0zYAgAhzB7Mej3NI4.jpg',
                'tipo_comida' => 'Asador',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Ubicado en Calzada La Huerta 2555-5, Col. Ex Hacienda La Huerta, en la ciudad de Morelia. Sirloin Stockade ofrece un espacio diseñado para disfrutar de una comida completa y variada en un ambiente 100% familiar. Este restaurante buffet es reconocido por su enfoque en satisfacer todos los gustos, desde opciones de ensaladas frescas hasta deliciosas especialidades como cortes de carne y mariscos.',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'MULA Tacos Necios',
                'direccion' => 'Blvd. García de León 1349, Chapultepec Sur',
                'telefono' => '0987654321',
                'imagen_url' => 'images/dest-320ed65c46a02919b8df88df433f70a04f38c1f6-uVBa6FP3tfPaqubTq6ka64cWRvE.jpg',
                'tipo_comida' => 'Tacos',
                'rango_precio' => '$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 4.2,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'En el corazón de Morelia, Michoacán, ubicado en Boulevard García de León #1349, Col. Chapultepec sur, se encuentra MULA TACOS NECIOS, un restaurante que redefine la experiencia de disfrutar de tacos. Con un ambiente acogedor y una terraza pet-friendly, este lugar invita a todos, desde familias hasta parejas en busca de una cita romántica, a deleitarse con su innovador menú. Aquí, los clásicos tacos callejeros se encuentran con combinaciones de ingredientes que prometen sorprender a tu paladar. Además, la coctelería de autor garantiza que cada sorbo sea una invitación a quedarse un poco más.
',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Macazaga Cava & Grill',
                'direccion' => 'Av Acueducto 285, Vasco de Quiroga',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-48c734e9b0475328532765c25594b467dade2ab5-GVpe0Ubjvds5h86QOULqf1HGQKp.jpg',
                'tipo_comida' => 'Internacional',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Desde su inauguración en noviembre de 2022, Macazaga Cava & Grill se ha establecido como un punto de encuentro esencial en Morelia, gracias a la visión hospitalaria de la familia Ortega Macazaga. Este encantador restaurante no solo sirve comidas, sino que ofrece una experiencia que celebra la vida y la comunidad. Situado estratégicamente en Av. Acueducto 285, ofrece vistas impresionantes al histórico acueducto de la ciudad, creando el marco perfecto para cada comida.',
                'fecha_creacion' => Carbon::now()
            ],
              [
                'nombre' => 'Restaurante Hickory Morelia',
                'direccion' => 'Gral. Mariano Arista 555, Chapultepec Oriente',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-a498efd1e6963af48699fb55064a4ee5002c767f-W2u1ZMni2eJIraLG0O28pnbpAGY.jpg',
                'tipo_comida' => 'Argentina',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'En el corazón de Chapultepec Oriente, en General Mariano Arista 555, se encuentra Hickory, un pequeño pero encantador restaurante que promete una experiencia culinaria inigualable centrada en la cocina a la leña. Este establecimiento, que combina la calidez de un proyecto familiar con la sofisticación de las empanadas argentinas y otras delicias cocinadas en horno de leña, se destaca por ofrecer sabores únicos que capturan la esencia de la auténtica cocina artesanal.',
                'fecha_creacion' => Carbon::now()
              ],
            [
                'nombre' => 'CUISH COCINA BOUTIQUE Morelia',
                'direccion' => 'C. de Santiago Tapia #60, Centro',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-f284900e5d569ea54c8ea428ab9cc5e97a85eb4e-HLvd9CrMIys2D5nPZhz4npVVJ0F.jpg',
                'tipo_comida' => 'Argentina',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Cuish Cocina & Boutique representa un encuentro único entre las ricas tradiciones culinarias de Oaxaca y Michoacán. Este espacio no solo promete una experiencia gastronómica excepcional a través de sus platillos, sino que también invita a los visitantes a sumergirse en un ambiente que celebra la herencia cultural de estos dos estados, ambos reconocidos por la UNESCO por su contribución inmaterial a la gastronomía mundial.',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Sirloin Stockade Morelia ',
                'direccion' => 'Plaza La Huerta, Calz. La Huerta 2555',
                'telefono' => '1234567890',
                'imagen_url' => 'images/dest-b9152aee0af52e543acf57d1753a6f2fb7b815d0-f3DoePv4Vs0zYAgAhzB7Mej3NI4.jpg',
                'tipo_comida' => 'Asador',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Ubicado en Calzada La Huerta 2555-5, Col. Ex Hacienda La Huerta, en la ciudad de Morelia. Sirloin Stockade ofrece un espacio diseñado para disfrutar de una comida completa y variada en un ambiente 100% familiar. Este restaurante buffet es reconocido por su enfoque en satisfacer todos los gustos, desde opciones de ensaladas frescas hasta deliciosas especialidades como cortes de carne y mariscos.',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Restaurante Salmones Morelia Suc. Siervo',
                'direccion' => 'Av Siervo de La Nacion s/n, Agustín Arriaga Rivera',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-1a9a46a7b4700524e673b2b345c82f90bcdd3e58-deT0nbHr4gyGC8Qm6pwHwgvOIJO.jpg',
                'tipo_comida' => 'Marisco',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Restaurante Salmones Morelia Suc. Siervo, especializado en comida del mar. Presumimos nuestras recetas genuinas elaboradas con ingredientes hechos en casa, lo que garantiza que no se puedan igualar. nuestra especialidad es el Salmon, pero los comensales podrán disfrutar de una gran variedad de pescados y mariscos.
',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Restaurante Rústico Morelia',
                'direccion' => 'Rey Tanganxoan 660, Félix Ireta',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-a88a47e9e3add019331cf6edd968954b6901c6ae-iHja45NSWxoyHnieZp2WXDh0L8w.jpg',
                'tipo_comida' => 'Fusión',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Rústico Morelia es un restaurante especializado en carnes y mariscos. el ambiente es espectacular cuenta con 3 ambientes, el jardín, la terraza, y una hermosa cabaña al estilo rustico. ',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Restaurante Terrazas Morelia',
                'direccion' => 'Av. Juan Pablo ll, Plaza Terrazas #3115, Col. Santa María de Guido, Interior 7',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-6553009f8761a41d10259dec3e2d5a7f28ecd258-FpfnFugVWK5LjvfSqspRK6YiLyK.jpg',
                'tipo_comida' => 'Caribeña',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Restaurante Terrazas Morelia, del mar a tu terraza. ',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Restaurante Salmones Morelia Suc. Río',
                'direccion' => 'Miguel de Cervantes Saavedra 718, Ventura Puente',
                'telefono' => '5555555555',
                'imagen_url' => 'images/dest-53abe615bde95461d1b1e396b921de58a4cc5fd3-4tZp89VBOnXonFlYe0Is2oclS4v.jpg',
                'tipo_comida' => 'Marisco',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Restaurante Salmones Morelia Suc. Rio, mariscos frescos con recetas originales, preparados al momento. El menú consta de entradas, caldos, pastas, platos fuertes, postres, bebidas…destacando el salmón. Nos distingue un excelente servicio, lo cual nos ha permitido prevalecer 24 años en la preferencia de nuestros clientes. ',
                'fecha_creacion' => Carbon::now()
            ],
            [
                'nombre' => 'Vicente Asador Brasa',
                'direccion' => 'Perif. Paseo de la República 58, Nueva Jacarandas',
                'telefono' => '5555555555',
                'imagen_url' => 'images/47820930-2.webp',
                'tipo_comida' => 'Asador',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Cortes de alta calidad y una gama amplia de platillos y mixología. ¡Adelante! Conoce nuestro gran sabor. ',
                'fecha_creacion' => Carbon::now()
            ],

                        [
                'nombre' => 'Mi Rancho Restaurant',
                'direccion' => 'Av Francisco I. Madero Pte 867, Centro histórico de Morelia',
                'telefono' => '5555555555',
                'imagen_url' => 'images/76332294-1.webp',
                'tipo_comida' => 'Mexicana',
                'rango_precio' => '$$',
                'ciudad' => 'Morelia',
                'calificacion_promedio' => 5.0,
                'incluir_en_auto_seleccion' => true,
                'activo' => true,
                'descripcion' => 'Céntrico restaurante decorado con artesanías que ofrece menú internacional, cortes y especialidades mexicanas. ',
                'fecha_creacion' => Carbon::now()
            ]

        ]);
    }
}
