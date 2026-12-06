@extends('layouts.app')

@section('title', 'Vérification en deux étapes')

@section('content')
<div class="em-breadcrumb">CONNEXION / VÉRIFICATION EN DEUX ÉTAPES</div>
<div class="em-title mb-1">Une dernière étape, et c'est parti.</div>
<p style="font-size:13px;color:#777">Confirmez votre identité pour accéder à votre compte.</p>

<div class="em-2fa">
    <div class="em-card">
        <span class="em-step-badge">Étape 2 sur 2</span>
        <h2 style="font-size:22px;text-transform:none">Entrez votre code</h2>
        <p style="font-size:13px;color:#777;margin-bottom:2px">Nous avons envoyé un code à 6 chiffres à</p>
        <p><strong>{{ $emailMasque }}</strong></p>

        @if(session('succes'))
            <div class="alert alert-success py-2" style="font-size:13px">{{ session('succes') }}</div>
        @endif
        @error('code')
            <div class="alert alert-danger py-2" style="font-size:13px">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('2fa.verify') }}" id="form-code">
            @csrf
            <label style="font-size:12px;font-weight:700">Code de vérification</label>
            <div class="em-codes" id="cases">
                @for($i = 0; $i < 6; $i++)
                    <input type="text" inputmode="numeric" maxlength="1" autocomplete="off" {{ $i === 0 ? 'autofocus' : '' }}>
                @endfor
            </div>
            <input type="hidden" name="code" id="code">
            <button class="em-btn em-btn-yellow w-100" id="btn-valider" style="padding:12px">Vérifier le code →</button>
        </form>

        <p style="font-size:12px;margin:14px 0 4px">
            Ce code expire dans <strong id="compte">--:--</strong>
        </p>

        <form method="POST" action="{{ route('2fa.resend') }}">
            @csrf
            <button class="btn btn-link p-0" style="font-size:12px;color:#222;font-weight:600"
                    @if($bloque) disabled @endif>
                Renvoyer un nouveau code
            </button>
        </form>
    </div>

    <div class="em-secu-box">
        <div class="lbl">Sécurité</div>
        <h3>Votre compte reste protégé.</h3>
        <p>L'authentification à deux facteurs vérifie que vous êtes bien le titulaire du compte avant de donner accès à vos réservations et à vos annonces.</p>
        <div class="tent">Tentatives restantes <span>{{ $restantes }}</span></div>
        <div class="note">Vous disposez de 5 codes au total. Chaque renvoi consomme une tentative.</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    
    const cases = [...document.querySelectorAll('#cases input')];
    const hidden = document.getElementById('code');

    function maj() {
        hidden.value = cases.map(c => c.value).join('');
        cases.forEach(c => c.classList.toggle('filled', c.value !== ''));
    }
    cases.forEach((c, i) => {
        c.addEventListener('input', () => {
            c.value = c.value.replace(/\D/g, '').slice(0, 1);
            if (c.value && cases[i + 1]) cases[i + 1].focus();
            maj();
        });
        c.addEventListener('keydown', e => {
            if (e.key === 'Backspace' && !c.value && cases[i - 1]) cases[i - 1].focus();
        });
        c.addEventListener('paste', e => {
            e.preventDefault();
            const t = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
            t.split('').forEach((ch, k) => { if (cases[k]) cases[k].value = ch; });
            (cases[Math.min(t.length, 5)] || cases[5]).focus();
            maj();
        });
    });
    document.getElementById('form-code').addEventListener('submit', e => {
        maj();
        if (hidden.value.length !== 6) e.preventDefault();
    });

    let reste = {{ $expireDans }};
    const compte = document.getElementById('compte');
    const btnValider = document.getElementById('btn-valider');
    function tickExpire() {
        const m = String(Math.floor(reste / 60)).padStart(2, '0');
        const s = String(reste % 60).padStart(2, '0');
        compte.textContent = m + ':' + s;
        if (reste <= 0) {
            compte.textContent = 'expiré';
            btnValider.disabled = true;
            return;
        }
        reste--;
        setTimeout(tickExpire, 1000);
    }
    tickExpire();
</script>
@endpush