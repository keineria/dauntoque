<?php

declare(strict_types=1);

namespace App\Services\Botones;

use App\Models\AppAdicional;
use App\Models\BotonClic;
use App\Models\BotonEnlace;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * App "Botón enlace personalizado": el dueño pone botones con el nombre y el enlace que quiera. Cada botón tiene
 * una dirección corta (dauntoque.com/b/CODIGO) que cuenta el clic y redirige, así se mide igual si lo
 * tocan en el perfil o si el dueño comparte la dirección por fuera.
 */
class Botones
{
    public static function app(int $userId): ?AppAdicional
    {
        return AppAdicional::de($userId, 'botones');
    }

    public static function vigente(int $userId): bool
    {
        return (bool) self::app($userId)?->vigente();
    }

    public static function activar(int $userId): AppAdicional
    {
        return AppAdicional::firstOrCreate(['user_id' => $userId, 'app' => 'botones'], [
            'activada_en' => now(),
            'vence_en' => now()->addDays((int) config('botones.dias_vigencia')),
        ]);
    }

    /** @return Collection<int, BotonEnlace> */
    public static function de(int $userId): Collection
    {
        return BotonEnlace::where('user_id', $userId)->orderBy('orden')->orderBy('id')
            ->limit((int) config('botones.maximo'))->get();
    }

    public static function crear(int $userId, array $datos): BotonEnlace
    {
        return BotonEnlace::create($datos + [
            'user_id' => $userId,
            'codigo' => self::codigoNuevo(),
            'orden' => (int) BotonEnlace::where('user_id', $userId)->max('orden') + 1,
        ]);
    }

    /** Código corto que nadie más tiene (letras y números sin los que se confunden: 0/O, 1/l/I). */
    public static function codigoNuevo(): string
    {
        $letras = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $codigo = '';
            for ($i = 0; $i < (int) config('botones.largo_codigo'); $i++) {
                $codigo .= $letras[random_int(0, strlen($letras) - 1)];
            }
        } while (BotonEnlace::where('codigo', $codigo)->exists());

        return $codigo;
    }

    /** Lo que muestra el perfil público, o null si la app no está activa o no hay botones visibles. */
    public static function publico(int $userId): ?array
    {
        if (!self::vigente($userId)) {
            return null;
        }
        $botones = self::de($userId)->where('mostrar', true)
            ->map(fn (BotonEnlace $b): array => ['nombre' => $b->nombre, 'url' => $b->corta() . '?d=p'])
            ->values()->all();

        return $botones ?: null;
    }

    /**
     * Texto del botón seguro: solo texto plano (letras, números, emojis y signos comunes), sin etiquetas,
     * llaves, comillas invertidas, barras invertidas ni caracteres de control.
     */
    public static function nombreSeguro(string $nombre): bool
    {
        return $nombre !== ''
            && mb_check_encoding($nombre, 'UTF-8')
            && preg_match('/[<>{}`\\\\\p{Cc}\p{Cf}]/u', str_replace("\u{200D}", '', $nombre)) === 0;
    }

    /**
     * Enlace seguro: solo direcciones web http/https completas, con dominio real, sin usuario/clave,
     * sin espacios, comillas, etiquetas ni caracteres de control, y que no apunte a otro enlace corto (/b/).
     * Se revisa al guardar y otra vez antes de redirigir.
     */
    public static function urlSegura(string $url): bool
    {
        if ($url === '' || strlen($url) > 500 || preg_match('/[\s<>"\'`{}|\\\\^\x00-\x1F\x7F]/', $url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }
        $partes = parse_url($url);
        $esquema = strtolower($partes['scheme'] ?? '');
        $host = strtolower($partes['host'] ?? '');
        if (!in_array($esquema, ['http', 'https'], true) || isset($partes['user']) || isset($partes['pass'])) {
            return false;
        }
        // Dominio real con punto y terminación de letras (ejemplo.com, wa.me): nada de IP, localhost ni nombres internos
        if (!preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+(?:[a-z]{2,63}|xn--[a-z0-9-]{2,59})$/', $host)) {
            return false;
        }
        $propio = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $esPropio = $host === $propio || $host === 'dauntoque.com' || str_ends_with($host, '.dauntoque.com');

        return !($esPropio && preg_match('#^/b/#i', (string) ($partes['path'] ?? '')));
    }

    /** ¿La visita la hace un robot o una vista previa de enlaces (WhatsApp, Facebook...)? Esas no cuentan. */
    public static function esRobot(?string $agente): bool
    {
        return blank($agente) || preg_match((string) config('botones.robots'), (string) $agente) === 1;
    }

    /**
     * Suma un clic al día de hoy, salvo que sea un robot o el mismo visitante repitiendo en pocos segundos.
     * Una sola fila por botón y día (no una por clic) para que la tabla no crezca sin control.
     */
    public static function registrarClic(BotonEnlace $boton, bool $desdePerfil, ?string $ip, ?string $agente): bool
    {
        if (self::esRobot($agente)) {
            return false;
        }
        $huella = 'boton-clic:' . $boton->id . ':' . sha1((string) $ip . '|' . (string) $agente);
        if (!Cache::add($huella, 1, (int) config('botones.segundos_repetido'))) {
            return false;
        }

        $columna = $desdePerfil ? 'perfil' : 'directo';
        DB::transaction(function () use ($boton, $columna): void {
            BotonClic::upsert(
                [['boton_id' => $boton->id, 'dia' => now()->toDateString(), 'perfil' => $columna === 'perfil' ? 1 : 0, 'directo' => $columna === 'directo' ? 1 : 0]],
                ['boton_id', 'dia'],
                [$columna => DB::raw($columna . ' + 1')],
            );
            $boton->increment('clics');
        });

        return true;
    }

    /**
     * Números del panel: totales, últimos 7 y 30 días, origen y la serie diaria de cada botón.
     *
     * @param  Collection<int, BotonEnlace>  $botones
     */
    public static function estadisticas(Collection $botones): array
    {
        $dias = (int) config('botones.dias_grafica');
        $desde = now()->startOfDay()->subDays($dias - 1);
        $filas = BotonClic::whereIn('boton_id', $botones->pluck('id'))
            ->where('dia', '>=', $desde->toDateString())
            ->get(['boton_id', 'dia', 'perfil', 'directo'])
            ->groupBy('boton_id');

        $hace7 = now()->startOfDay()->subDays(6);
        $porBoton = [];
        $resumen = ['total' => 0, 'semana' => 0, 'mes' => 0, 'perfil' => 0, 'directo' => 0];
        foreach ($botones as $boton) {
            $suyas = $filas->get($boton->id, collect())->keyBy(fn (BotonClic $f): string => $f->dia->toDateString());
            $serie = [];
            for ($d = $desde->copy(); $d->lte(now()); $d->addDay()) {
                $f = $suyas->get($d->toDateString());
                $serie[] = ['dia' => $d->toDateString(), 'clics' => $f ? $f->perfil + $f->directo : 0];
            }
            $semana = $suyas->filter(fn (BotonClic $f): bool => $f->dia->gte($hace7))->sum(fn (BotonClic $f): int => $f->perfil + $f->directo);
            $porBoton[$boton->id] = [
                'serie' => $serie,
                'maximo' => max(1, ...array_column($serie, 'clics')),
                'semana' => $semana,
                'mes' => array_sum(array_column($serie, 'clics')),
                'perfil' => (int) $suyas->sum('perfil'),
                'directo' => (int) $suyas->sum('directo'),
            ];
            $resumen['total'] += $boton->clics;
            $resumen['semana'] += $semana;
            $resumen['mes'] += $porBoton[$boton->id]['mes'];
            $resumen['perfil'] += $porBoton[$boton->id]['perfil'];
            $resumen['directo'] += $porBoton[$boton->id]['directo'];
        }

        return ['botones' => $porBoton, 'resumen' => $resumen, 'desde' => Carbon::parse($desde)];
    }
}
