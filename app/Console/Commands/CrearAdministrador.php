<?php

namespace App\Console\Commands;

use App\Models\Perfil;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CrearAdministrador extends Command
{
    protected $signature = 'usuarios:crear-admin {email : Correo de la cuenta} {--nombre=Administrador : Nombre visible}';

    protected $description = 'Crea una cuenta de administrador con una contraseña ingresada en la terminal';

    public function handle(): int
    {
        $validator = Validator::make([
            'email' => User::normalizarCorreo($this->argument('email')),
            'nombre' => trim($this->option('nombre')),
            'password' => $this->secret('Contraseña para el administrador', false),
        ], [
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
            'nombre' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'max:72', Password::min(8)],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $datos = $validator->validated();
        $usuario = new User(['name' => $datos['nombre'], 'email' => $datos['email'], 'password' => $datos['password']]);
        $usuario->perfil_id = Perfil::administrador()->id;

        try {
            $usuario->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('Ya existe una cuenta con ese correo.');

            return self::FAILURE;
        }

        $this->info('Administrador creado.');

        return self::SUCCESS;
    }
}
