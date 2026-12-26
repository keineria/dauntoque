{{-- Aviso para activar la verificación en dos pasos: sale una vez por ingreso a quien no la tiene (App\Support\DosPasos).
     "Ahora no" lo pospone un mes; la X o Escape lo cierran solo por esta sesión. --}}
<dialog class="dp-aviso" id="aviso-dos-pasos" aria-labelledby="dp-titulo" aria-describedby="dp-texto">
    <button type="button" class="dt-ico dp-x" data-dp="sesion" aria-label="Cerrar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
    <span class="dp-escudo" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M8.8 12l2.2 2.2 4.4-4.4"/></svg>
    </span>
    <h2 id="dp-titulo">Protege tu cuenta con un segundo paso</h2>
    <p id="dp-texto">Además de tu contraseña, al entrar escribes un código que cambia en tu celular. Así nadie puede cambiar tu perfil ni tus datos de pago, aunque sepa tu contraseña.</p>
    <ul>
        <li>Se configura una sola vez, en dos minutos.</li>
        <li>Funciona con Google Authenticator, Microsoft Authenticator o Authy.</li>
        <li>Te damos códigos de respaldo por si pierdes el celular.</li>
    </ul>
    <div class="dp-acciones">
        <form method="POST" action="/dashboard/cuenta/dos-pasos">@csrf<button type="submit" class="dt-btn pri" autofocus>Activar ahora</button></form>
        <button type="button" class="dt-btn" data-dp="mes">Ahora no, recuérdame en un mes</button>
    </div>
</dialog>
<style>
    .dp-aviso { width:min(440px, calc(100vw - 32px)); max-height:calc(100dvh - 32px); overflow:auto; margin:auto; padding:30px 26px 24px; border:1px solid var(--border); border-radius:28px; background:var(--card-solid); color:var(--text); box-shadow:var(--shadow-lg); }
    .dp-aviso::backdrop { background:rgba(0,0,0,.6); backdrop-filter:blur(4px); }
    .dp-aviso[open] { animation:dp-entrar .22s ease-out; }
    @keyframes dp-entrar { from { opacity:0; transform:translateY(12px); } }
    @media (prefers-reduced-motion: reduce) { .dp-aviso[open] { animation:none; } }
    .dp-x { position:absolute; right:14px; top:14px; width:40px; height:40px; }
    .dp-escudo { width:60px; height:60px; border-radius:20px; display:grid; place-items:center; background:var(--primary-soft); color:var(--link); border:1px solid var(--primary-line); }
    .dp-escudo svg { width:30px; height:30px; }
    .dp-aviso h2 { margin:18px 0 8px; font-size:21px; line-height:1.2; font-weight:900; letter-spacing:-.02em; text-wrap:balance; }
    .dp-aviso p { margin:0; color:var(--muted); font-size:14px; }
    .dp-aviso ul { margin:16px 0 22px; padding:0; list-style:none; display:grid; gap:8px; font-size:13.5px; }
    .dp-aviso li { position:relative; padding-left:24px; }
    .dp-aviso li::before { content:""; position:absolute; left:3px; top:4px; width:6px; height:10px; border:solid var(--ok-t); border-width:0 2px 2px 0; transform:rotate(45deg); }
    .dp-acciones { display:grid; gap:10px; }
    .dp-acciones .dt-btn { width:100%; height:46px; }
</style>
<script>
    (() => {
        const aviso = document.getElementById('aviso-dos-pasos');
        const responder = (cuando) => {
            if (aviso.open) aviso.close();
            // Si falla la conexión no pasa nada: el aviso vuelve a salir en la siguiente página
            fetch('/dashboard/cuenta/dos-pasos/recordar', {
                method: 'POST', keepalive: true,
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ cuando }),
            }).catch(() => {});
        };
        aviso.querySelectorAll('[data-dp]').forEach((b) => b.addEventListener('click', () => responder(b.dataset.dp)));
        aviso.addEventListener('cancel', (e) => { e.preventDefault(); responder('sesion'); });
        aviso.showModal();
    })();
</script>
