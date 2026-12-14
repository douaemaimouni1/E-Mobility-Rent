@extends('layouts.app')
@section('title', 'Vérification en deux étapes')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth-redesign.css') }}">
@endpush
@section('content')
<section class="ui-auth em-auth-v2 em-auth-2fa">
    <div class="ui-auth-visual em-auth-security">
        <span class="ui-eyebrow">Sécurité du compte</span>
        <h2>Votre compte reste protégé.</h2>
        <p>L'authentification en deux étapes aide à vérifier votre identité.</p>
    </div>
    <div class="ui-auth-content">
        <span class="ui-eyebrow">Étape 2 sur 2</span>
        <h1>Vérification par code 2FA</h1>
        <p class="ui-muted">Saisissez le code à six chiffres envoyé à <strong>{{ $emailMasque }}</strong>.</p>
        @if(session('succes'))
            <div class="alert alert-success" role="status">{{ session('succes') }}</div>
        @endif
        @error('code') <div class="alert alert-danger" role="alert">{{ $message }}</div> @enderror
        <form method="POST" action="{{ route('2fa.verify') }}" id="form-code">
            @csrf
            <fieldset class="em-auth-code-fieldset">
                <legend>Code de vérification</legend>
                <div class="em-codes" id="cases">
                    @for($i = 0; $i < 6; $i++)
                        <input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}" aria-label="Chiffre {{ $i + 1 }}" {{ $i === 0 ? 'autofocus' : '' }} required>
                    @endfor
                </div>
            </fieldset>
            <input type="hidden" name="code" id="code">
            <p id="code-feedback" class="ui-error" role="status"></p>
            <button type="submit" class="ui-btn ui-btn-primary ui-btn-block" id="btn-valider">Vérifier le code</button>
        </form>
        <p class="em-auth-timer">Ce code expire dans <strong id="compte">--:--</strong></p>
        <form method="POST" action="{{ route('2fa.resend') }}">
            @csrf
            <button type="submit" class="em-auth-resend" @if($bloque || $restantes <= 0) disabled @endif>Renvoyer un nouveau code</button>
        </form>
        <p class="ui-muted mt-3 mb-0">Envois restants : <strong>{{ $restantes }}</strong>. Chaque renvoi consomme un envoi.</p>
    </div>
</section>
@endsection
@push('scripts')
<script>
(() => {
    const cases = Array.from(document.querySelectorAll('#cases input'));
    const hidden = document.getElementById('code');
    const form = document.getElementById('form-code');
    const compte = document.getElementById('compte');
    const bouton = document.getElementById('btn-valider');
    const feedback = document.getElementById('code-feedback');
    const deadline = Date.now() + Math.max(0, Number(@json($expireDans))) * 1000;
    function maj() {
        hidden.value = cases.map(c => c.value).join('');
        cases.forEach(c => c.classList.toggle('filled', Boolean(c.value)));
    }
    function remplir(texte, debut = 0) {
        const chiffres = texte.replace(/\D/g, '').slice(0, 6);
        if (!chiffres) return;
        if (chiffres.length === 6) debut = 0;
        cases.slice(debut).forEach(c => c.value = '');
        Array.from(chiffres).forEach((ch, i) => {
            if (cases[debut + i]) cases[debut + i].value = ch;
        });
        cases[Math.min(debut + chiffres.length, 5)].focus();
        maj();
    }
    cases.forEach((c, i) => {
        c.addEventListener('input', () => {
            const digits = c.value.replace(/\D/g, '');
            if (digits.length > 1) { remplir(digits, i); return; }
            c.value = digits.slice(0, 1);
            if (c.value && cases[i + 1]) cases[i + 1].focus();
            feedback.textContent = '';
            maj();
        });
        c.addEventListener('keydown', e => {
            if (e.key === 'Backspace' && !c.value && cases[i - 1]) cases[i - 1].focus();
            if (e.key === 'ArrowLeft' && cases[i - 1]) { e.preventDefault(); cases[i - 1].focus(); }
            if (e.key === 'ArrowRight' && cases[i + 1]) { e.preventDefault(); cases[i + 1].focus(); }
        });
        c.addEventListener('paste', e => {
            e.preventDefault();
            remplir(e.clipboardData.getData('text'), i);
        });
    });
    form.addEventListener('submit', e => {
        maj();
        if (!/^\d{6}$/.test(hidden.value) || Date.now() >= deadline) {
            e.preventDefault();
            feedback.textContent = 'Saisissez un code valide ou demandez un nouveau code.';
        }
    });
    function tick() {
        const reste = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        compte.textContent = reste === 0 ? 'expiré' :
            String(Math.floor(reste / 60)).padStart(2, '0') + ':' + String(reste % 60).padStart(2, '0');
        bouton.disabled = reste === 0;
        if (reste > 0) setTimeout(tick, 250);
    }
    maj(); tick();
})();
</script>
@endpush
