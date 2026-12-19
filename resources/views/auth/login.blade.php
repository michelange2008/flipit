@extends('layout')
@section('title', 'Connexion')
@section('main-class', 'narrow auth-page')
@section('content')
<p class="eyebrow">BENTORNATO</p><h1>On reprend<br>l’italien ?</h1><p class="muted">Un code par email, et vous voilà connecté.</p>
<form action="{{ route('login.send') }}" method="post" class="panel">@csrf
<label for="email">Votre adresse email</label><input id="email" name="email" type="email" required maxlength="255" autocomplete="email" autofocus placeholder="vous@exemple.fr" value="{{ old('email', session('login_email')) }}">
@error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
<p class="field-help">Utilisez l’adresse autorisée pour votre compte. Votre connexion sera mémorisée pendant 6 mois sur cet appareil.</p>
<div class="form-actions"><button class="button primary">Recevoir mon code</button><a href="{{ route('home') }}" class="button quiet">Annuler</a></div>
</form>
@endsection