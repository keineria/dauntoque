<x-guest-layout>
    <x-slot name="titulo">Verificación en dos pasos</x-slot>

    {{-- Con los 6 dígitos completos entra solo; el código de respaldo se escribe y se envía a mano --}}
    <div x-data="{ enviando: false, respaldo: false, codigo: '',
                   revisar() { if (!this.respaldo && !this.enviando && /^\d{6}$/.test(this.codigo.replace(/\s/g, ''))) this.$nextTick(() => this.$refs.formulario.requestSubmit()); },
                   cambiar() { this.respaldo = !this.respaldo; this.codigo = ''; this.$nextTick(() => this.$refs.codigo.focus()); } }">
        <h2>Verificación en dos pasos</h2>
        <p class="dt-sub" x-text="respaldo ? 'Escribe uno de los códigos de respaldo que guardaste al activarla. Cada uno sirve una sola vez.' : 'Escribe el código de 6 dígitos que muestra ahora tu app autenticadora para DaUnToque.'">Escribe el código de 6 dígitos que muestra ahora tu app autenticadora para DaUnToque.</p>

        <form method="POST" action="/dos-pasos" x-ref="formulario" @submit="enviando = true" style="margin-top:18px">
            @csrf
            <div class="ac-campo">
                <label class="dt-label" for="codigo" x-text="respaldo ? 'Código de respaldo' : 'Código de la app'">Código</label>
                <input id="codigo" class="dt-input" name="codigo" x-ref="codigo" x-model="codigo" @input="revisar()" required autofocus autocomplete="one-time-code" maxlength="20"
                       inputmode="numeric" :inputmode="respaldo ? 'text' : 'numeric'" autocapitalize="none" spellcheck="false" placeholder="123456" :placeholder="respaldo ? 'xxxx-xxxx' : '123456'"
                       style="height:54px;font-size:20px;letter-spacing:.2em;text-align:center">
                @foreach ($errors->get('codigo') as $mensaje)<p class="ac-error" role="alert">{{ $mensaje }}</p>@endforeach
            </div>
            <button type="submit" class="dt-btn pri ac-enviar" :disabled="enviando">
                <span x-show="!enviando">Entrar</span><span x-show="enviando" x-cloak>Verificando…</span>
            </button>
        </form>

        <p class="ac-pie"><button type="button" class="ac-link" style="border:0;background:none;padding:6px;font-size:inherit;cursor:pointer" @click="cambiar()" x-text="respaldo ? 'Usar el código de la app' : 'No tengo el celular: usar un código de respaldo'">No tengo el celular: usar un código de respaldo</button></p>
        <p class="ac-pie" style="margin-top:4px"><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
    </div>
</x-guest-layout>
