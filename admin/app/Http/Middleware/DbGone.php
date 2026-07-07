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
            $servername = config('database.connections.pgsql.host');
            $username = config('database.connections.pgsql.username');
            $password = config('database.connections.pgsql.password');
            $db_name = config('database.connections.mysql.database');

            // Create connection
            $conn = new mysqli($servername, $username, $password);
            // Check connection
            if ($conn->connect_error) {
                return response()->json("Connection failed: " . $conn->connect_error);
            }

            // Create database
            $sql = "CREATE DATABASE " . $db_name;

            $conn->query($sql);

            // Roll back all migrations and migrate them again
            Artisan::call('migrate:refresh');
            // Fill tables with seeds
            Artisan::call('db:seed');

            return redirect('/');
        }
    }
}
