@extends('layout')
@section('title', 'Votre code de connexion')
@section('main-class', 'narrow auth-page')
@section('content')
<p class="eyebrow">ENCORE UN PETIT PAS</p><h1>Votre code,<br>et c’est parti.</h1><p class="muted">Si cette adresse est autorisée, un code a été envoyé à<br><span class="email-address">{{ session('login_email') }}</span>.</p>
@if(app()->environment('local') && config('flipit.local_code') && config('mail.default') === 'log' && session('local_code'))<aside class="local-notice">Essai local · aucun email envoyé.<br>Votre code : <strong id="local-code">{{ session('local_code') }}</strong></aside>@endif
<form action="{{ route('login.check') }}" method="post" class="panel">@csrf
<label for="code">Code à 6 chiffres</label><input id="code" class="code-input" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" required autofocus placeholder="000000">
@error('code')<p class="error" role="alert">{{ $message }}</p>@enderror
<p class="field-help">Le code reste valable 10 minutes. Pensez à vérifier vos courriers indésirables.</p>
<div class="form-actions"><button class="button primary">Se connecter</button><a href="{{ route('login') }}" class="button quiet">Nouveau code</a></div>
</form>
@endsection