<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modelos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->string('codigo', 20)->unique();
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('colores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 255)->unique();
            $table->string('rgb_code', 15);
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tipos_vehiculo', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_vehiculo', 100)->unique();
            $table->string('abreviatura', 10)->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('marcas', function (Blueprint $table) {
            $table->id();
            $table->string('marca', 100)->unique();
            $table->string('abreviatura', 10)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('color_id')->constrained('colores');
            $table->foreignId('marca_id')->constrained('marcas');
            $table->foreignId('tipo_vehiculo_id')->constrained('tipos_vehiculo');
            $table->foreignId('modelo_id')->constrained('modelos');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('imagenes', function (Blueprint $table) {
            $table->id();
            $table->boolean('perfil');
            $table->string('ruta', 255);
            $table->foreignId('vehiculo_id')->constrained('vehiculos');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('funciones', function (Blueprint $table) {
            $table->id();
            $table->string('funcion', 100)->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('es_reemplazable');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tipos_contrato', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_contrato', 100)->unique();
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('personal', function (Blueprint $table) {
            $table->id();
            $table->string('nombres', 255);
            $table->string('apellidos', 255);
            $table->string('imagen_path', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('personal_id')->constrained('personal');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('vacaciones', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->foreignId('personal_id')->constrained('personal');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->boolean('turno_mañana');
            $table->boolean('turno_tarde');
            $table->boolean('turno_noche');
            $table->boolean('vacaciones');
            $table->decimal('salario', 10, 2);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->char('tipo_empleado', 1);
            $table->foreignId('personal_id')->constrained('personal');
            $table->foreignId('tipo_contrato_id')->constrained('tipos_contrato');
            $table->foreignId('funcion_id')->constrained('funciones');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('departamentos', function (Blueprint $table) {
            $table->id();
            $table->string('departamento');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('provincias', function (Blueprint $table) {
            $table->id();
            $table->string('provincia');
            $table->foreignId('departamento_id')->constrained('departamentos');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('distritos', function (Blueprint $table) {
            $table->id();
            $table->string('distrito');
            $table->foreignId('provincia_id')->constrained('provincias');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sectores', function (Blueprint $table) {
            $table->id();
            $table->string('sector');
            $table->string('area');
            $table->text('descripcion')->nullable();
            $table->foreignId('distrito_id')->constrained('distritos');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('zonas', function (Blueprint $table) {
            $table->id();
            $table->string('zona');
            $table->text('descripcion')->nullable();
            $table->foreignId('sector_id')->constrained('sectores');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tipos_usuario', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_usuario');
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'nombres');
            $table->string('apellidos')->nullable();
            $table->renameColumn('email', 'correo');

            $table->unsignedBigInteger('tipo_usuario_id')->nullable();
            $table->foreign('tipo_usuario_id')->references('id')->on('tipos_usuario');
        });

        Schema::create('programaciones', function (Blueprint $table) {
            $table->id();
            $table->char('turno', 1)->comment('M: Mañana, T: Tarde, N: Noche');
            $table->date('fecha_inicio');
            $table->date('fecha_termino');
            $table->boolean('lunes');
            $table->boolean('martes');
            $table->boolean('miercoles');
            $table->boolean('jueves');
            $table->boolean('viernes');
            $table->boolean('sabado');
            $table->boolean('domingo');
            $table->foreignId('zona_id')->constrained('zonas');
            $table->foreignId('usuario_id')->constrained('users');
            $table->foreignId('vehiculo_id')->constrained('vehiculos');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ocupantes', function (Blueprint $table) {
            // Agrego un ID para la tabla para no complicarse con algunas cosas ya que el ORM de laravel tiene deficiencias con claves primarias compuestas.
            $table->id();
            $table->foreignId('programacion_id')->constrained('programaciones');
            $table->foreignId('personal_id')->constrained('personal');
            $table->unique(['programacion_id', 'personal_id']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tipo_usuario_id']);
            $table->dropColumn(['tipo_usuario_id', 'apellidos']);
            $table->renameColumn('nombres', 'name');
            $table->renameColumn('correo', 'email');
        });

        Schema::dropIfExists('ocupantes');
        Schema::dropIfExists('programaciones');
        Schema::dropIfExists('tipos_usuario');
        Schema::dropIfExists('zonas');
        Schema::dropIfExists('sectores');
        Schema::dropIfExists('distritos');
        Schema::dropIfExists('provincias');
        Schema::dropIfExists('departamentos');
        Schema::dropIfExists('contratos');
        Schema::dropIfExists('vacaciones');
        Schema::dropIfExists('asistencias');
        Schema::dropIfExists('personal');
        Schema::dropIfExists('tipos_contrato');
        Schema::dropIfExists('funciones');
        Schema::dropIfExists('imagenes');
        Schema::dropIfExists('vehiculos');
        Schema::dropIfExists('marcas');
        Schema::dropIfExists('tipos_vehiculo');
        Schema::dropIfExists('colores');
        Schema::dropIfExists('modelos');
    }
};
