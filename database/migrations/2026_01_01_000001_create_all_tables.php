<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('email')->unique();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('telefono')->nullable();
            $table->enum('role', ['administrador', 'jefe_area', 'capturista', 'consulta'])->default('capturista');
            $table->string('area')->nullable(); // Industria y Comercio, Desarrollo Urbano, Proteccion Civil, Ingresos
            $table->boolean('activo')->default(true);
            $table->timestamp('ultimo_acceso')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('contribuyentes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique(); // CONT-001
            $table->string('nombre_negocio');
            $table->string('propietario');
            $table->string('rfc')->unique();
            $table->string('curp')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->text('direccion');
            $table->string('colonia')->nullable();
            $table->string('giro_comercial')->nullable();
            $table->enum('tipo', ['persona_fisica', 'persona_moral'])->default('persona_fisica');
            $table->foreignId('registrado_por')->constrained('users');
            $table->timestamps();
        });

        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contribuyente_id')->constrained()->onDelete('cascade');
            $table->string('area'); // industria_comercio, desarrollo_urbano, proteccion_civil
            $table->string('tipo_documento');
            $table->string('nombre_archivo');
            $table->string('ruta_archivo');
            $table->enum('estatus', ['verificado', 'en_revision', 'vencido'])->default('en_revision');
            $table->date('fecha_vencimiento')->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('subido_por')->constrained('users');
            $table->foreignId('verificado_por')->nullable()->constrained('users');
            $table->timestamp('fecha_verificacion')->nullable();
            $table->timestamps();
        });

        Schema::create('roles_permisos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_rol');
            $table->string('permiso');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('bitacora', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('accion');
            $table->string('modulo');
            $table->text('detalles')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('bitacora');
        Schema::dropIfExists('roles_permisos');
        Schema::dropIfExists('documentos');
        Schema::dropIfExists('contribuyentes');
        Schema::dropIfExists('users');
    }
};
