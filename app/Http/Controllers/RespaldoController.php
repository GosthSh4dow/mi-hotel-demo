<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RespaldoController extends Controller
{
    protected function dir(): string
    {
        $dir = storage_path('app/respaldos');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }

    protected function nombre(): string
    {
        return 'respaldo_' . now()->format('Ymd_His') . '.sql';
    }

    public function indice()
    {
        $archivos = collect(glob($this->dir() . '/*.sql') ?: [])
            ->map(fn ($ruta) => [
                'nombre' => basename($ruta),
                'tamano' => filesize($ruta),
                'fecha' => date('Y-m-d H:i:s', filemtime($ruta)),
                'ruta' => $ruta,
            ])
            ->sortByDesc('fecha')->values();

        $driver = DB::getDriverName();
        $db = config('database.connections.' . config('database.default') . '.database');

        return view('respaldos.indice', compact('archivos', 'driver', 'db'));
    }

    public function crear()
    {
        $driver = DB::getDriverName();
        $destino = $this->dir() . '/' . $this->nombre();

        if ($driver === 'sqlite') {
            $origen = DB::getConfig('database');
            if (! is_file($origen)) {
                return back()->with('error', 'No se encontró el archivo SQLite.');
            }
            copy($origen, $destino . '.sqlite');
            // También genera un .sql portable para restaurar en cualquier motor.
            $this->volcarSqlite($origen, $destino);

            return redirect()->route('respaldos.indice')->with('ok', 'Respaldo creado: ' . basename($destino));
        }

        // MySQL/MariaDB: primero mysqldump, si falla volcado PHP puro.
        try {
            $this->volcarMysql($destino);
        } catch (\Throwable $e) {
            $this->volcarMysqlPhp($destino);
        }

        if (! is_file($destino) || filesize($destino) < 100) {
            return back()->with('error', 'No se pudo crear el respaldo.');
        }

        return redirect()->route('respaldos.indice')->with('ok', 'Respaldo creado: ' . basename($destino));
    }

    public function descargar(string $archivo)
    {
        $ruta = $this->rutaSegura($archivo);

        return response()->download($ruta);
    }

    public function eliminar(string $archivo)
    {
        return redirect()->route('respaldos.indice')->with('error', 'Función desactivada en modo demo. Ningún usuario puede eliminar.');
    }

    public function restaurar(Request $peticion)
    {
        $datos = $peticion->validate([
            'sql' => ['required', 'file', 'max:51200', 'mimetypes:text/plain,application/sql,application/octet-stream,text/x-sql'],
        ], [
            'sql.required' => 'Sube un archivo .sql.',
            'sql.max' => 'El archivo no puede pasar de 50 MB.',
        ]);

        $tmp = $datos['sql']->getRealPath();
        $contenido = file_get_contents($tmp);
        if ($contenido === false || trim($contenido) === '') {
            return back()->with('error', 'El archivo está vacío.');
        }
        if (stripos($contenido, 'CREATE TABLE') === false && stripos($contenido, 'INSERT INTO') === false) {
            return back()->with('error', 'No parece un respaldo .sql válido.');
        }

        $driver = DB::getDriverName();

        try {
            if ($driver === 'sqlite') {
                $this->restaurarSqlite($contenido);
            } else {
                $this->restaurarMysql($contenido);
            }
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Falló la restauración: ' . $e->getMessage());
        }

        return redirect()->route('respaldos.indice')->with('ok', 'Restauración completada. Verifica los datos.');
    }

    /** Descarga directa sin guardar (botón secundario). */
    public function descargaDirecta(): StreamedResponse
    {
        $driver = DB::getDriverName();
        $nombre = $this->nombre();

        if ($driver === 'sqlite') {
            $origen = DB::getConfig('database');

            return response()->streamDownload(function () use ($origen) {
                readfile($origen);
            }, str_replace('.sql', '.sqlite', $nombre));
        }

        $tmp = tempnam(sys_get_temp_dir(), 'resp_') . '.sql';
        try {
            $this->volcarMysql($tmp);
        } catch (\Throwable) {
            $this->volcarMysqlPhp($tmp);
        }

        return response()->streamDownload(function () use ($tmp) {
            readfile($tmp);
            @unlink($tmp);
        }, $nombre);
    }

    // ---------- volcado ----------

    protected function volcarMysql(string $destino): void
    {
        $c = config('database.connections.' . config('database.default'));
        $bin = trim((string) shell_exec('command -v mysqldump')) ?: 'mysqldump';
        $cmd = sprintf(
            '%s --routines --triggers --single-transaction --quick --skip-lock-tables -h %s -P %s -u %s %s %s > %s 2>&1',
            escapeshellcmd($bin),
            escapeshellarg($c['host'] ?? '127.0.0.1'),
            escapeshellarg((string) ($c['port'] ?? '3306')),
            escapeshellarg($c['username'] ?? 'root'),
            $c['password'] !== null && $c['password'] !== '' ? '-p' . escapeshellarg($c['password']) : '',
            escapeshellarg($c['database']),
            escapeshellarg($destino)
        );
        exec($cmd, $salida, $codigo);
        if ($codigo !== 0 || ! is_file($destino) || filesize($destino) < 100) {
            throw new \RuntimeException('mysqldump falló: ' . implode("\n", $salida));
        }
    }

    /** Volcado PHP puro (sin depender del binario). */
    protected function volcarMysqlPhp(string $destino): void
    {
        $pdo = DB::connection()->getPdo();
        $db = config('database.connections.' . config('database.default') . '.database');
        $fh = fopen($destino, 'w');
        fwrite($fh, "-- Respaldo Mi Hotel " . now()->toDateTimeString() . "\nSET FOREIGN_KEY_CHECKS=0;\n\n");
        $tablas = $pdo->query('SHOW FULL TABLES WHERE TABLE_TYPE = "BASE TABLE"')->fetchAll(\PDO::FETCH_NUM);
        foreach ($tablas as [$tabla]) {
            if ($tabla === 'migrations') {
                continue;
            }
            $crear = $pdo->query("SHOW CREATE TABLE `{$tabla}`")->fetch(\PDO::FETCH_ASSOC);
            fwrite($fh, "DROP TABLE IF EXISTS `{$tabla}`;\n" . ($crear['Create Table'] ?? '') . ";\n\n");
            $filas = $pdo->query("SELECT * FROM `{$tabla}`")->fetchAll(\PDO::FETCH_ASSOC);
            foreach (array_chunk($filas, 200) as $lote) {
                $vals = [];
                foreach ($lote as $f) {
                    $vals[] = '(' . implode(',', array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($f))) . ')';
                }
                $cols = implode(',', array_map(fn ($c) => "`{$c}`", array_keys($lote[0])));
                fwrite($fh, "INSERT INTO `{$tabla}` ({$cols}) VALUES\n" . implode(",\n", $vals) . ";\n");
            }
            fwrite($fh, "\n");
        }
        fwrite($fh, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($fh);
    }

    protected function volcarSqlite(string $origen, string $destino): void
    {
        $pdo = new \PDO('sqlite:' . $origen);
        $fh = fopen($destino, 'w');
        fwrite($fh, "-- Respaldo SQLite Mi Hotel " . now()->toDateTimeString() . "\n");
        foreach ($pdo->query("SELECT sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $f) {
            fwrite($fh, $f['sql'] . ";\n");
        }
        foreach ($pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(\PDO::FETCH_COLUMN) as $tabla) {
            foreach ($pdo->query("SELECT * FROM \"{$tabla}\"")->fetchAll(\PDO::FETCH_ASSOC) as $fila) {
                $vals = implode(',', array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($fila)));
                fwrite($fh, "INSERT INTO \"{$tabla}\" VALUES ({$vals});\n");
            }
        }
        fclose($fh);
    }

    // ---------- restauración ----------

    protected function restaurarMysql(string $sql): void
    {
        // Intento con binario mysql (más fiel con triggers/vistas).
        $c = config('database.connections.' . config('database.default'));
        $bin = trim((string) shell_exec('command -v mysql'));
        if ($bin !== '') {
            $tmp = tempnam(sys_get_temp_dir(), 'rest_') . '.sql';
            file_put_contents($tmp, $sql);
            $cmd = sprintf(
                '%s -h %s -P %s -u %s %s %s < %s 2>&1',
                escapeshellcmd($bin),
                escapeshellarg($c['host'] ?? '127.0.0.1'),
                escapeshellarg((string) ($c['port'] ?? '3306')),
                escapeshellarg($c['username'] ?? 'root'),
                $c['password'] !== null && $c['password'] !== '' ? '-p' . escapeshellarg($c['password']) : '',
                escapeshellarg($c['database']),
                escapeshellarg($tmp)
            );
            exec($cmd, $salida, $codigo);
            @unlink($tmp);
            if ($codigo === 0) {
                return;
            }
        }

        // Fallback: ejecutar por sentencias.
        DB::unprepared('SET FOREIGN_KEY_CHECKS=0;');
        foreach ($this->partirSql($sql) as $sentencia) {
            $s = trim($sentencia);
            if ($s === '' || str_starts_with($s, '--')) {
                continue;
            }
            DB::unprepared($s);
        }
        DB::unprepared('SET FOREIGN_KEY_CHECKS=1;');
    }

    protected function restaurarSqlite(string $sql): void
    {
        $pdo = DB::connection()->getPdo();
        $pdo->exec('PRAGMA foreign_keys=OFF;');
        foreach ($this->partirSql($sql) as $sentencia) {
            $s = trim($sentencia);
            if ($s === '') {
                continue;
            }
            try {
                $pdo->exec($s);
            } catch (\Throwable) {
                // Si la tabla ya existe, vaciar e insertar.
                if (stripos($s, 'INSERT INTO') === 0) {
                    $pdo->exec($s);
                }
            }
        }
        $pdo->exec('PRAGMA foreign_keys=ON;');
    }

    /** Parte un .sql por ";" fuera de strings. */
    protected function partirSql(string $sql): array
    {
        $partes = [];
        $actual = '';
        $comilla = null;
        $len = strlen($sql);
        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            if ($comilla) {
                $actual .= $ch;
                if ($ch === $comilla && $sql[$i - 1] !== '\\') {
                    $comilla = null;
                }
            } elseif ($ch === "'" || $ch === '"' || $ch === '`') {
                $comilla = $ch;
                $actual .= $ch;
            } elseif ($ch === ';') {
                $partes[] = $actual;
                $actual = '';
            } else {
                $actual .= $ch;
            }
        }
        if (trim($actual) !== '') {
            $partes[] = $actual;
        }

        return $partes;
    }

    protected function rutaSegura(string $archivo): string
    {
        $base = basename($archivo);
        if (! str_ends_with($base, '.sql')) {
            abort(404);
        }
        $ruta = $this->dir() . '/' . $base;
        if (! is_file($ruta)) {
            abort(404);
        }

        return $ruta;
    }
}
