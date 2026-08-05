<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@clases.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $demoUser = User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'demo@clases.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::factory()->create([
            'name' => 'María García',
            'email' => 'maria@clases.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $activities = [
            [
                'name' => 'Cocina Básica Mexicana',
                'description' => 'Aprende a preparar platillos tradicionales como tacos, salsas y guisados. Ideal para principiantes.',
                'duration_minutes' => 120,
                'price' => 350.00,
                'city' => 'Querétaro',
                'state' => 'Querétaro',
                'location' => 'Centro Culinario, Av. Constituyentes 120',
                'image' => 'cocina',
            ],
            [
                'name' => 'Fotografía Digital',
                'description' => 'Domina la composición, iluminación y edición básica con tu cámara o smartphone.',
                'duration_minutes' => 180,
                'price' => 500.00,
                'city' => 'Ciudad de México',
                'state' => 'Ciudad de México',
                'location' => 'Estudio Lumina, Col. Roma Norte',
                'image' => 'fotografia',
            ],
            [
                'name' => 'Python para Principiantes',
                'description' => 'Introducción a la programación con Python: variables, funciones, listas y proyectos prácticos.',
                'duration_minutes' => 240,
                'price' => 400.00,
                'city' => 'León',
                'state' => 'Guanajuato',
                'location' => 'TechHub León, Blvd. López Mateos 1502',
                'image' => 'python',
            ],
            [
                'name' => 'Carpintería Artesanal',
                'description' => 'Construye muebles pequeños con herramientas manuales y eléctricas básicas.',
                'duration_minutes' => 300,
                'price' => 600.00,
                'city' => 'Querétaro',
                'state' => 'Querétaro',
                'location' => 'Taller Madera Viva, Zona Industrial',
                'image' => 'carpinteria',
            ],
            [
                'name' => 'Primeros Auxilios',
                'description' => 'Técnicas esenciales de reanimación, heridas, quemaduras y respuesta ante emergencias.',
                'duration_minutes' => 150,
                'price' => 280.00,
                'city' => 'Guadalajara',
                'state' => 'Jalisco',
                'location' => 'Centro Médico Formativo, Av. López Mateos',
                'image' => 'primeros-auxilios',
            ],
            [
                'name' => 'Pintura al Óleo',
                'description' => 'Explora color, textura y técnicas clásicas para crear tu primera obra en óleo.',
                'duration_minutes' => 180,
                'price' => 450.00,
                'city' => 'Monterrey',
                'state' => 'Nuevo León',
                'location' => 'Galería Creativa, San Pedro Garza García',
                'image' => 'pintura',
            ],
        ];

        foreach ($activities as $data) {
            $activity = Activity::create($data);

            for ($week = 1; $week <= 3; $week++) {
                Schedule::create([
                    'activity_id' => $activity->id,
                    'start_at' => now()->addWeeks($week)->setTime(10, 0),
                    'end_at' => now()->addWeeks($week)->setTime(10, 0)->addMinutes($activity->duration_minutes),
                    'capacity' => 8,
                    'is_available' => true,
                ]);

                Schedule::create([
                    'activity_id' => $activity->id,
                    'start_at' => now()->addWeeks($week)->setTime(17, 0),
                    'end_at' => now()->addWeeks($week)->setTime(17, 0)->addMinutes($activity->duration_minutes),
                    'capacity' => 8,
                    'is_available' => true,
                ]);
            }
        }

        $allActivities = Activity::all();

        Reservation::create([
            'user_id' => $demoUser->id,
            'activity_id' => $allActivities[0]->id,
            'schedule_id' => $allActivities[0]->schedules()->first()->id,
            'status' => 'pending',
            'notes' => 'Primera reserva de ejemplo',
        ]);

        Reservation::create([
            'user_id' => $demoUser->id,
            'activity_id' => $allActivities[1]->id,
            'schedule_id' => $allActivities[1]->schedules()->first()->id,
            'status' => 'completed',
            'notes' => 'Clase completada',
        ]);

        Reservation::create([
            'user_id' => $demoUser->id,
            'activity_id' => $allActivities[2]->id,
            'schedule_id' => $allActivities[2]->schedules()->first()->id,
            'status' => 'cancelled',
            'notes' => 'Cancelada por el usuario',
        ]);
    }
}
