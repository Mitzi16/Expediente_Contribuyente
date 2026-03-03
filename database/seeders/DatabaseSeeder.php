<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Contribuyente;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ── Users ──────────────────────────────── */
        User::create([
            'nombre'    => 'Administrador',
            'apellidos' => 'General',
            'email'     => 'admin@municipio.gob.mx',
            'username'  => 'admin',
            'password'  => Hash::make('admin123'),
            'role'      => 'administrador',
            'area'      => null,
            'activo'    => true,
        ]);

        User::create([
            'nombre'    => 'Maria Garcia',
            'apellidos' => 'Hernandez',
            'email'     => 'industria@municipio.gob.mx',
            'username'  => 'industria',
            'password'  => Hash::make('industria123'),
            'role'      => 'jefe_area',
            'area'      => 'Industria y Comercio',
            'activo'    => true,
        ]);

        User::create([
            'nombre'    => 'Pedro Sanchez',
            'apellidos' => 'Ramirez',
            'email'     => 'desarrollo@municipio.gob.mx',
            'username'  => 'desarrollo',
            'password'  => Hash::make('desarrollo123'),
            'role'      => 'jefe_area',
            'area'      => 'Desarrollo Urbano',
            'activo'    => true,
        ]);

        User::create([
            'nombre'    => 'Ana Ruiz',
            'apellidos' => 'Perez',
            'email'     => 'proteccion@municipio.gob.mx',
            'username'  => 'proteccion',
            'password'  => Hash::make('proteccion123'),
            'role'      => 'jefe_area',
            'area'      => 'Proteccion Civil',
            'activo'    => true,
        ]);

        /* ── Contribuyentes de ejemplo ──────────── */
        $admin = User::where('username', 'admin')->first();

        Contribuyente::create([
            'codigo'          => 'CONT-001',
            'nombre_negocio'  => 'Comercial Los Arcos S.A. de C.V.',
            'propietario'     => 'Juan Perez Gomez',
            'rfc'             => 'CLA201015AB1',
            'telefono'        => '2491234567',
            'email'           => 'arcos@email.com',
            'direccion'       => 'Calle Libertad 45, Centro',
            'colonia'         => 'Centro',
            'giro_comercial'  => 'Comercio al por menor',
            'tipo'            => 'persona_moral',
            'registrado_por'  => $admin->id,
        ]);

        Contribuyente::create([
            'codigo'          => 'CONT-002',
            'nombre_negocio'  => 'Abarrotes El Sol',
            'propietario'     => 'Roberto Jimenez',
            'rfc'             => 'AES180523KL9',
            'telefono'        => '2499876543',
            'email'           => 'sol@email.com',
            'direccion'       => 'Av. Reforma 120, Barrio de San Sebastian',
            'colonia'         => 'San Sebastian',
            'giro_comercial'  => 'Abarrotes',
            'tipo'            => 'persona_fisica',
            'registrado_por'  => $admin->id,
        ]);

        Contribuyente::create([
            'codigo'          => 'CONT-003',
            'nombre_negocio'  => 'Farmacia Central',
            'propietario'     => 'Laura Mendoza Torres',
            'rfc'             => 'FCA150812QW3',
            'telefono'        => '2495551234',
            'email'           => 'farmacia@email.com',
            'direccion'       => 'Portal Morelos 8, Centro',
            'colonia'         => 'Centro',
            'giro_comercial'  => 'Farmacia',
            'tipo'            => 'persona_moral',
            'registrado_por'  => $admin->id,
        ]);
    }
}
