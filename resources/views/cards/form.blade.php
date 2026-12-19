@extends('layout')
@section('title', $card->exists ? 'Modifier une carte' : 'Nouvelle carte')
@section('main-class', 'narrow')
@section('content')
<a href="{{ route('home') }}" class="back-link">Retour aux cartes</a>
<p class="eyebrow">MON VOCABULAIRE</p><h1>{{ $card->exists ? 'Modifier une carte' : 'Un nouveau mot.' }}</h1><p class="muted">Une expression aujourd’hui, un réflexe demain.</p>
<form method="post" action="{{ $card->exists ? route('cards.update', $card) : route('cards.store') }}" class="panel card-form">@csrf @if($card->exists) @method('PUT') @endif
@if($errors->any())<div class="error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label for="french">Français <span class="language-tag">FR</span></label><textarea id="french" name="french" required maxlength="500" rows="2" placeholder="Le mot ou l’expression en français" autofocus>{{ old('french', $card->french) }}</textarea>
<label for="italian">Italien <span class="language-tag green">IT</span></label><textarea id="italian" name="italian" lang="it" required maxlength="500" rows="2" placeholder="La traduzione in italiano">{{ old('italian', $card->italian) }}</textarea>
<fieldset><legend>Difficulté</legend><div class="difficulty-options">@foreach(['easy' => 'Facile', 'hard' => 'Difficile'] as $value => $label)<label class="difficulty-option"><input type="radio" name="difficulty" value="{{ $value }}" @checked(old('difficulty', $card->difficulty) === $value)><span class="{{ $value }}">{{ $label }}</span></label>@endforeach</div></fieldset>
<input type="hidden" name="unknown" value="0"><label class="checkbox-label"><input type="checkbox" name="unknown" value="1" @checked(old('unknown', $card->unknown))>Je ne connais pas encore cette expression</label>
@if($card->exists)<p class="muted metadata">Créée le {{ $card->created_at->format('d/m/Y') }} · {{ $card->last_used_at ? 'Dernière révision le '.$card->last_used_at->format('d/m/Y') : 'Pas encore révisée' }}</p>@endif
<div class="form-actions"><button class="button primary"><x-icon name="check"/>Enregistrer</button><a href="{{ route('home') }}" class="button quiet">Annuler</a></div>
</form>
@endsection