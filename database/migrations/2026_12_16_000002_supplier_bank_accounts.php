<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\ConfigurationUrlParser;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('proveedores_cuentas')) {
            Schema::create('proveedores_cuentas', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('proveedores_id')->index();
                $table->unsignedBigInteger('moneda_id')->index();
                $table->string('banco', 100);
                $table->string('numero_cuenta', 50);
                $table->string('cci', 20)->nullable();
                $table->boolean('state')->default(true);
                $table->timestamps();
            });
        }
        Schema::table('orden_compra', function (Blueprint $table) {
            if (!Schema::hasColumn('orden_compra', 'cuenta_bancaria_id')) $table->unsignedBigInteger('cuenta_bancaria_id')->nullable();
            if (!Schema::hasColumn('orden_compra', 'banco')) $table->string('banco', 100)->nullable();
            if (!Schema::hasColumn('orden_compra', 'cci')) $table->string('cci', 20)->nullable();
        });
        if (DB::getDefaultConnection() === 'pgsql_migrations') {
            $application = (new ConfigurationUrlParser)->parseConfiguration(config('database.connections.pgsql'));
            $username = $application['username'] ?? null;
            if ($username && $username !== DB::connection()->getConfig('username')) {
                $role = '"'.str_replace('"', '""', $username).'"';
                DB::statement('GRANT SELECT, INSERT, UPDATE ON TABLE proveedores_cuentas TO '.$role);
                $sequence = DB::selectOne('SELECT pg_get_serial_sequence(?, ?) AS name', ['proveedores_cuentas', 'id'])->name;
                if ($sequence) DB::statement('GRANT USAGE, SELECT ON SEQUENCE '.$sequence.' TO '.$role);
            }
        }
    }

    public function down(): void { /* Preserve supplier accounts and purchase snapshots. */ }
};
