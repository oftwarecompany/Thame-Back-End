<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla Psicologo
        Schema::create('psicologos', function (Blueprint $table) {
            $table->id('idPsicologo');
            $table->string('Nombre', 145);
            $table->string('Apellido', 145);
            $table->string('Licencia', 45)->unique();
            $table->string('NumeroTelefonico', 15)->nullable();
            $table->string('PerfilProfesional', 128)->nullable();
            $table->string('contraseña', 60);
            $table->string('FotoPerfil', 45);
        });

        // Tabla Administrador
        Schema::create('administradores', function (Blueprint $table) {
            $table->id('IdAdministrador');
            $table->string('Nombre', 145);
            $table->string('Apellido', 145);
            $table->string('email', 65)->unique();
            $table->date('FechaRegistro');
            $table->dateTime('FechaBaja')->nullable();
            $table->string('contraseña', 60);
            $table->string('IconoPerfil', 45)->nullable();
        });

        // Tabla Paciente
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id('idPaciente');
            $table->string('Nombre', 145);
            $table->string('Apellido', 145);
            $table->string('email', 65)->unique();
            $table->date('FechaRegistro');
            $table->dateTime('FechaBaja')->nullable();
            $table->integer('NivelTAS_20')->nullable();
            $table->unsignedBigInteger('Psicologo_idPsicologo');
            $table->string('Contraseña', 60);
            $table->string('IconoPerfil', 45)->nullable();

            $table->foreign('Psicologo_idPsicologo')
                  ->references('idPsicologo')->on('psicologos')
                  ->onUpdate('no action')->onDelete('no action');
        });

        // Tabla TAS20
        Schema::create('tas20', function (Blueprint $table) {
            $table->id('idTAS_20');
            $table->string('Pregunta', 256);
            $table->string('RespuestaCorrecta', 256);
            $table->string('RespuestaIncorrecta1', 145);
            $table->string('RespuestaIncorrecta2', 145);
            $table->string('RespuestaIncorrecta3', 145);
            $table->unsignedBigInteger('Paciente_idPaciente');

            $table->foreign('Paciente_idPaciente')
                  ->references('idPaciente')->on('pacientes')
                  ->onUpdate('no action')->onDelete('no action');
        });

        // Tabla Diario_Emociones
        Schema::create('diario_emociones', function (Blueprint $table) {
            $table->id('idDiarioEmociones');
            $table->date('Fecha');
            $table->string('Contenido', 1000);
            $table->string('Emociones', 145);
            $table->unsignedBigInteger('Paciente_idPaciente');

            $table->foreign('Paciente_idPaciente')
                  ->references('idPaciente')->on('pacientes')
                  ->onUpdate('no action')->onDelete('no action');
        });

        // Tabla Juegos
        Schema::create('juegos', function (Blueprint $table) {
            $table->id('idJuegos');
            $table->string('Nombre', 45);
        });

        // Tabla PacienteJuegos
        Schema::create('paciente_juegos', function (Blueprint $table) {
            $table->unsignedBigInteger('Paciente_idPaciente');
            $table->unsignedBigInteger('Juegos_idJuegos');
            $table->integer('Puntaje');
            $table->primary(['Paciente_idPaciente', 'Juegos_idJuegos']);

            $table->foreign('Paciente_idPaciente')
                  ->references('idPaciente')->on('pacientes')
                  ->onUpdate('no action')->onDelete('no action');

            $table->foreign('Juegos_idJuegos')
                  ->references('idJuegos')->on('juegos')
                  ->onUpdate('no action')->onDelete('no action');
        });

        // Tabla Multimedia
        Schema::create('multimedia', function (Blueprint $table) {
            $table->id('idMultimedia');
            $table->enum('Tipo', ['audio', 'video', 'imagen']);
            $table->string('Ubicacion', 45);
        });

        // Tabla JuegosMultimedia
        Schema::create('juegos_multimedia', function (Blueprint $table) {
            $table->unsignedBigInteger('Juegos_idJuegos');
            $table->unsignedBigInteger('Multimedia_idMultimedia');
            $table->primary(['Juegos_idJuegos', 'Multimedia_idMultimedia']);

            $table->foreign('Juegos_idJuegos')
                  ->references('idJuegos')->on('juegos')
                  ->onUpdate('no action')->onDelete('no action');

            $table->foreign('Multimedia_idMultimedia')
                  ->references('idMultimedia')->on('multimedia')
                  ->onUpdate('no action')->onDelete('no action');
        });

        // Tabla AdministradorPsicologo
        Schema::create('administrador_psicologo', function (Blueprint $table) {
            $table->unsignedBigInteger('Psicologo_idPsicologo');
            $table->unsignedBigInteger('Administrador_IdAdministrador');
            $table->string('Descripcion', 256);
            $table->primary(['Psicologo_idPsicologo', 'Administrador_IdAdministrador']);

            $table->foreign('Psicologo_idPsicologo')
                  ->references('idPsicologo')->on('psicologos')
                  ->onUpdate('no action')->onDelete('no action');

            $table->foreign('Administrador_IdAdministrador')
                  ->references('IdAdministrador')->on('administradores')
                  ->onUpdate('no action')->onDelete('no action');
        });

        // Tabla AdministradorPaciente
        Schema::create('administrador_paciente', function (Blueprint $table) {
            $table->unsignedBigInteger('Paciente_idPaciente');
            $table->unsignedBigInteger('Administrador_IdAdministrador');
            $table->string('Descripcion', 256);
            $table->primary(['Paciente_idPaciente', 'Administrador_IdAdministrador']);

            $table->foreign('Paciente_idPaciente')
                  ->references('idPaciente')->on('pacientes')
                  ->onUpdate('no action')->onDelete('no action');

            $table->foreign('Administrador_IdAdministrador')
                  ->references('IdAdministrador')->on('administradores')
                  ->onUpdate('no action')->onDelete('no action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrador_paciente');
        Schema::dropIfExists('administrador_psicologo');
        Schema::dropIfExists('juegos_multimedia');
        Schema::dropIfExists('multimedia');
        Schema::dropIfExists('paciente_juegos');
        Schema::dropIfExists('juegos');
        Schema::dropIfExists('diario_emociones');
        Schema::dropIfExists('tas20');
        Schema::dropIfExists('pacientes');
        Schema::dropIfExists('administradores');
        Schema::dropIfExists('psicologos');
    }
};