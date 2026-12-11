<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Datos de demostración: categorías, flota, tarifas, accesorios, reservas,
 * mantenimientos y devoluciones, para probar el sistema sin cargar nada a mano.
 *
 * Uso: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $categorias = [
            ['nombre' => 'Sedán', 'descripcion' => 'Autos cómodos para ciudad y carretera', 'capacidad_pasajeros' => 5],
            ['nombre' => 'SUV', 'descripcion' => 'Espacio y altura para viajes largos', 'capacidad_pasajeros' => 7],
            ['nombre' => 'Hatchback', 'descripcion' => 'Compactos y económicos para la ciudad', 'capacidad_pasajeros' => 5],
            ['nombre' => 'Camioneta', 'descripcion' => 'Doble cabina para trabajo y campo', 'capacidad_pasajeros' => 5],
        ];
        $catIds = [];
        foreach ($categorias as $c) {
            $catIds[$c['nombre']] = DB::table('categorias')->insertGetId($c + ['activo' => 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        $tarifas = [
            ['Sedán', 'Diaria sedán', 280], ['SUV', 'Diaria SUV', 420],
            ['Hatchback', 'Diaria hatchback', 220], ['Camioneta', 'Diaria camioneta', 480],
        ];
        foreach ($tarifas as [$cat, $nombre, $monto]) {
            DB::table('tarifas')->insert(['nombre' => $nombre, 'monto' => $monto, 'moneda' => 'BOB', 'categoria_id' => $catIds[$cat], 'created_at' => $now, 'updated_at' => $now]);
        }

        $flota = [
            ['3456-KLM', 'Toyota', 'Corolla', 2023, 'Blanco', 'automatica', 18500, 280, 'gasolina', 'Sedán', 'disponible'],
            ['4821-BNP', 'Hyundai', 'Tucson', 2022, 'Gris', 'automatica', 41200, 420, 'gasolina', 'SUV', 'reservado'],
            ['5190-CRT', 'Suzuki', 'Swift', 2024, 'Rojo', 'manual', 6800, 220, 'gasolina', 'Hatchback', 'disponible'],
            ['2987-DXS', 'Toyota', 'Hilux', 2021, 'Plata', 'manual', 78300, 480, 'diesel', 'Camioneta', 'mantenimiento'],
            ['6012-FGH', 'Kia', 'Sportage', 2023, 'Azul', 'automatica', 22900, 420, 'gasolina', 'SUV', 'disponible'],
            ['3770-JKL', 'Nissan', 'Versa', 2022, 'Negro', 'automatica', 35600, 280, 'gasolina', 'Sedán', 'reservado'],
            ['5533-MNB', 'Chevrolet', 'Onix', 2024, 'Blanco', 'manual', 9100, 220, 'gasolina', 'Hatchback', 'disponible'],
            ['4408-PQR', 'Mitsubishi', 'L200', 2022, 'Gris', 'manual', 54800, 480, 'diesel', 'Camioneta', 'disponible'],
        ];
        $vehIds = [];
        foreach ($flota as [$placa, $marca, $modelo, $anio, $color, $trans, $km, $precio, $comb, $cat, $estado]) {
            $vehIds[] = DB::table('vehiculos')->insertGetId([
                'placa' => $placa, 'marca' => $marca, 'modelo' => $modelo, 'anio' => $anio, 'color' => $color,
                'transmision' => $trans, 'km_actual' => $km, 'km_inicial' => $km - 5000, 'km_ultimo_mantenimiento' => $km - 3000,
                'precio_diario' => $precio, 'combustible' => $comb, 'categoria_id' => $catIds[$cat], 'estado' => $estado,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        foreach ([
            ['GPS', 'Navegador GPS con mapas de Bolivia', 35, 6],
            ['Silla para bebé', 'Silla homologada de 0 a 4 años', 40, 4],
            ['Portaequipaje', 'Barras y caja de techo', 60, 2],
            ['Conductor adicional', 'Habilita a un segundo conductor', 50, 99],
        ] as [$n, $d, $p, $s]) {
            DB::table('accesorios')->insert(['nombre' => $n, 'descripcion' => $d, 'precio' => $p, 'stock' => $s, 'activo' => 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        $cliente = DB::table('users')->where('username', 'usuario1')->value('id');
        $recep = DB::table('users')->where('username', 'recepcionista')->value('id');
        $reservas = [
            [1, -12, -8, 'completada', 'pagado'],
            [1, 2, 5, 'confirmada', 'pagado'],
            [5, 6, 9, 'confirmada', 'pagado'],
            [2, 0, 4, 'pendiente', 'pendiente'],
            [6, 1, 3, 'solicitada', 'pendiente'],
            [0, 10, 14, 'solicitada', 'pendiente'],
            [2, -20, -15, 'completada', 'pagado'],
        ];
        foreach ($reservas as $i => [$veh, $ini, $fin, $estado, $pago]) {
            $dias = $fin - $ini;
            $precio = $flota[$veh][7];
            $rid = DB::table('reservas')->insertGetId([
                'user_id' => $cliente, 'vehiculo_id' => $vehIds[$veh],
                'fecha_inicio' => $now->copy()->addDays($ini)->toDateString(),
                'fecha_fin' => $now->copy()->addDays($fin)->toDateString(),
                'estado' => $estado, 'estado_pago' => $pago, 'monto_total' => $dias * $precio,
                'created_at' => $now->copy()->addDays($ini - 3), 'updated_at' => $now,
            ]);
            if ($estado === 'completada') {
                DB::table('devoluciones')->insert([
                    'reserva_id' => $rid, 'fecha_hora_devolucion' => $now->copy()->addDays($fin)->setTime(10, 30),
                    'usuario_recibe_id' => $recep, 'condiciones_vehiculo' => 'Sin daños, tanque lleno',
                    'estado' => 'completada', 'km_retorno' => $flota[$veh][6], 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            DB::table('notificaciones')->insert([
                'reserva_id' => $rid, 'user_id' => $cliente, 'tipo' => 'reserva',
                'titulo' => 'Reserva #'.$rid.' '.$estado, 'mensaje' => 'Tu reserva está en estado '.$estado.'.',
                'leida' => $i > 3 ? 0 : 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        DB::table('mantenimientos')->insert([
            'vehiculo_id' => $vehIds[3], 'km_inicio' => 78300, 'estado' => 'en_progreso',
            'checks' => json_encode(['aceite' => true, 'frenos' => false, 'neumaticos' => true]),
            'observaciones' => 'Cambio de pastillas de freno', 'created_at' => $now, 'updated_at' => $now,
        ]);
    }
}
