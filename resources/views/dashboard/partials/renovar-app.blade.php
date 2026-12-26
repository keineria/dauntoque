{{-- Renovación de una app con la pasarela del país. $r = App\Services\AppsPagas::porRenovar(...), null si aún no toca --}}
@if($r)
    @if($r['enLinea'])
        <form method="POST" action="/dashboard/apps/{{ $r['app'] }}/renovar" style="margin:0;display:grid;gap:6px;justify-items:start" x-data="{ enviando: false }" @submit="enviando = true" @pageshow.window="enviando = false">
            @csrf
            <button class="dt-btn pri" type="submit" :disabled="enviando" x-text="enviando ? 'Abriendo el pago…' : @js('Renovar · ' . $r['precio'])">Renovar · {{ $r['precio'] }}</button>
            <small class="dt-sub" style="margin:0;font-size:12px">Un año. Pago seguro con {{ $r['pasarela'] }}</small>
        </form>
    @elseif($whatsapp ?? null)
        <a class="dt-btn pri" style="justify-self:start" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}?text={{ rawurlencode('Hola, quiero renovar ' . \App\Services\AppsPagas::NOMBRES[$r['app']] . ' de mi perfil.') }}">Renovar por WhatsApp</a>
    @endif
@endif
