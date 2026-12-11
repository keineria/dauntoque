{{-- App "Botón enlace personalizado": botones del dueño. Pasan por su dirección corta (/b/CODIGO) que cuenta el clic --}}
<template x-if="p.botones && p.botones.length">
    <nav class="pp-bt" aria-label="Enlaces">
        <template x-for="(b, i) in p.botones" :key="i">
            <a class="pp-bt-a" :class="p.forma" :href="b.url" target="_blank" rel="noopener" @click="if (p.preview) $event.preventDefault()">
                <span class="ajusta" x-text="b.nombre"></span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none"><path d="M7 17 17 7M8 7h9v9"/></svg>
            </a>
        </template>
    </nav>
</template>
