<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Support\Galeria;
use App\Support\ImageStore;
use App\Support\MediosPago;
use App\Support\RedesSociales;
use App\Support\Tipografias;
use Illuminate\Support\Str;

class PublicProfileController extends Controller
{
    /**
     * Cualquier nickname del usuario lleva a su perfil activo.
     * Devuelve [perfil activo, nickname del enlace maestro].
     */
    private function resolver(string $nickname): array
    {
        $perfilReferencia = Profile::where('nickname', $nickname)->firstOrFail();

        $linkMaestro = Profile::maestroDe($perfilReferencia->user_id)?->nickname ?? $nickname;
        $perfil = Profile::activoDe($perfilReferencia->user_id) ?? abort(404);

        return [$perfil, $linkMaestro];
    }

    public function show($nickname)
    {
        [$perfil, $linkMaestro] = $this->resolver($nickname);

        $diseno = is_array($perfil->design_config) ? $perfil->design_config : (json_decode($perfil->design_config ?? '', true) ?: []);
        $color = $diseno['color_primario'] ?? '#3b82f6';

        $boton = \App\Services\Agenda\Agenda::botonDe($perfil);

        // Datos que pinta la plantilla compartida (partials/perfil-publico), la misma de la vista previa del editor
        $datos = [
            'nombre' => $perfil->nombre ?: $perfil->nickname,
            'profesion' => $perfil->profesion,
            'bio' => $perfil->bio,
            'foto' => ImageStore::esPropia($perfil->foto_perfil) ? $perfil->foto_perfil : null,
            'tipo' => $perfil->tipo_perfil,
            'alineacion' => $diseno['alineacion'] ?? $perfil->alineacion ?? 'centro',
            'estructura' => $diseno['layout_estructura'] ?? 'clasica',
            'tema' => in_array($diseno['tema_base'] ?? '', ['crystal', 'matte', 'luxury', 'corporativo', 'sport', 'minimalista', 'onyx', 'medianoche', 'rose', 'esmeralda'], true) ? $diseno['tema_base'] : 'crystal',
            'color' => preg_match('/^#[0-9a-fA-F]{3,8}$/', $color) ? $color : '#3b82f6',
            'tipografia' => Tipografias::valida($diseno['tipografia'] ?? null),
            'forma' => in_array($diseno['forma_botones'] ?? '', ['rounded-none', 'rounded-md', 'rounded-xl', 'rounded-2xl', 'rounded-full', '-skew-x-12'], true) ? $diseno['forma_botones'] : 'rounded-2xl',
            'telefono' => $perfil->telefono,
            'correo' => $perfil->correo_contacto,
            'direccion' => $perfil->direccion,
            'pagos' => MediosPago::publicos($perfil->payment_methods),
            // El SVG de cada red sale del catálogo del servidor, nunca de lo guardado (anti-XSS)
            'redes' => RedesSociales::sanear($perfil->redes_sociales),
            'galeria' => Galeria::publica($perfil->galeria),
            'enlace' => Profile::urlPublica($linkMaestro),
            'vcf' => url('/' . $linkMaestro . '/vcf'),
            // Botón "Agendar cita" solo cuando la agenda recibe reservas en línea y el dueño no lo ocultó en este perfil
            'agenda' => \App\Services\Agenda\Agenda::modoPublico($perfil->user_id) === 'activa' && $boton['visible'] ? Profile::urlPublica($linkMaestro) . '/agenda' : null,
            'agenda_prioridad' => $boton['prioridad'],
            // Califícame: sello de estrellas, los comentarios que eligió el dueño y el botón para calificar
            'calificame' => \App\Services\Calificame\Calificame::publico($perfil->user_id, $linkMaestro),
            // Música: canción destacada y lista de Spotify (reproductor oficial, el visitante toca play)
            'musica' => \App\Services\Musica\Musica::publico($perfil->user_id),
            // Botón enlace personalizado: botones propios que pasan por su dirección corta para contar el clic
            'botones' => \App\Services\Botones\Botones::publico($perfil->user_id),
            'preview' => false,
        ];

        // Perfiles de prueba, vacíos o con el servicio vencido: se ven, pero Google no los guarda
        $indexar = \App\Services\Seo\SeoPerfil::indexable(Profile::maestroDe($perfil->user_id) ?? $perfil);

        return view('public.profile', compact('perfil', 'datos', 'indexar'));
    }

    public function descargarVCF($nickname)
    {
        [$perfil, $linkMaestro] = $this->resolver($nickname);

        // Texto escapado según vCard 3.0: barra invertida, punto y coma, coma y saltos de línea
        $linea = fn ($valor) => str_replace(['\\', ';', ',', "\r\n", "\n", "\r"], ['\\\\', '\\;', '\\,', '\\n', '\\n', '\\n'], trim((string) $valor));

        // N: apellidos;nombre. El primer nombre va como nombre y el resto como apellidos
        $partes = preg_split('/\s+/u', trim((string) $perfil->nombre), 2);

        $vcf = "BEGIN:VCARD\r\n";
        $vcf .= "VERSION:3.0\r\n";
        $vcf .= "N:" . $linea($partes[1] ?? '') . ";" . $linea($partes[0] ?? '') . ";;;\r\n";
        $vcf .= "FN:" . $linea($perfil->nombre) . "\r\n";
        if($perfil->profesion) $vcf .= "TITLE:" . $linea($perfil->profesion) . "\r\n";
        if($perfil->telefono) $vcf .= "TEL;TYPE=CELL:" . $linea($perfil->telefono) . "\r\n";
        if($perfil->correo_contacto) $vcf .= "EMAIL;TYPE=WORK:" . $linea($perfil->correo_contacto) . "\r\n";
        if($perfil->direccion) $vcf .= "ADR;TYPE=WORK:;;" . $linea($perfil->direccion) . ";;;;\r\n";

        // URL Limpia en la agenda del celular
        $vcf .= "URL:" . Profile::urlPublica($linkMaestro) . "\r\n";

        // Solo se incrusta la foto si es una imagen propia del portal (nunca otros archivos del servidor).
        // El tipo sale del contenido real (no de la extensión) y la línea se dobla a 75 caracteres.
        if($perfil->foto_perfil && ImageStore::esPropia($perfil->foto_perfil)) {
            $data = file_get_contents(realpath(public_path(ltrim($perfil->foto_perfil, '/'))));
            $tipos = ['image/jpeg' => 'JPEG', 'image/png' => 'PNG', 'image/gif' => 'GIF', 'image/webp' => 'WEBP'];
            $tipo = $tipos[@getimagesizefromstring($data)['mime'] ?? ''] ?? null;
            if ($tipo) {
                $foto = "PHOTO;ENCODING=b;TYPE=$tipo:" . base64_encode($data);
                $vcf .= rtrim(chunk_split($foto, 74, "\r\n "), " \r\n") . "\r\n";
            }
        }
        $vcf .= "END:VCARD\r\n";

        // Nombre de archivo: versión ASCII segura y la original en UTF-8 (filename*)
        $nombre = trim(str_replace(['"', '\\', '/', "\r", "\n"], '', (string) $perfil->nombre)) ?: 'contacto';
        $ascii = trim(preg_replace('/[^A-Za-z0-9 ._-]/', '', Str::ascii($nombre))) ?: 'contacto';

        return response($vcf)
            ->header('Content-Type', 'text/vcard; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $ascii . '.vcf"; filename*=UTF-8\'\'' . rawurlencode($nombre . '.vcf'));
    }
}
