<?php

namespace App\Http\Middleware;

use App\Models\BackupDatabase;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use mysqli;

class DbGone
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            DB::getPdo();

            return $next($request);
        } catch (\Throwable $th) {
            $driver = config('database.default');

            if ($driver === 'pgsql') {
                $connConfig = config('database.connections.pgsql');
                $dsn = "pgsql:host={$connConfig['host']};port={$connConfig['port']};dbname=postgres";
                try {
                    $pdo = new \PDO($dsn, $connConfig['username'], $connConfig['password']);
                    $pdo->exec("CREATE DATABASE \"{$connConfig['database']}\"");
                } catch (\Throwable $e) {
                    return response()->json("Connection failed: " . $e->getMessage());
                }
            } else {
                $connConfig = config('database.connections.mysql');
                $conn = new mysqli($connConfig['host'] ?? '127.0.0.1', $connConfig['username'], $connConfig['password']);
                if ($conn->connect_error) {
                    return response()->json("Connection failed: " . $conn->connect_error);
                }
                $conn->query("CREATE DATABASE " . $connConfig['database']);
            }

            // Roll back all migrations and migrate them again
            Artisan::call('migrate:refresh');
            // Fill tables with seeds
            Artisan::call('db:seed');

            return redirect('/');
        }
    }
}
