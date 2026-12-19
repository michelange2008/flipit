@extends('layout')
@section('title', 'Apprentissage')
@section('body-class', 'game-page')
@section('no-header', 'yes')
@section('no-footer', 'yes')
@push('head')
<script src="{{ asset('learning.js') }}" defer></script>
@endpush
@section('content')
<div id="learning" data-action="{{ route('learning.act', $learning) }}">
    <div class="game-top"><a class="brand" href="{{ route('home') }}">Flip<span>’</span>It<span class="brand-dot">.</span></a><span class="game-count" id="learning-count" role="status">{{ $state['remaining'] }} à apprendre</span></div>
    <div class="game-instruction"><p class="eyebrow">APPRENTISSAGE</p><p>Retrouvez le mot français, puis retournez la carte.</p></div>
    <div id="learning-card-area" @if (!$state['card']) hidden @endif>
        <div class="flashcard" id="learning-card" data-side="{{ $state['revealed'] ? 'french' : 'italian' }}">
            <button type="button" class="card-face" id="learning-flip" @disabled($state['revealed'])>
                <span class="card-language" id="learning-language">{{ $state['revealed'] ? 'FRANÇAIS' : 'ITALIEN' }}</span>
                <span class="card-word" id="learning-word" aria-live="polite">{{ $state['revealed'] ? ($state['card']['french'] ?? '') : ($state['card']['italian'] ?? '') }}</span>
                <span class="flip-hint" id="learning-hint">{{ $state['revealed'] ? 'Vous connaissez ce mot ?' : 'Touchez pour afficher le français' }}</span>
            </button>
            <div class="card-controls learning-controls">
                <button type="button" class="answer-button" id="learning-later" @if (!$state['revealed']) hidden @endif>À revoir</button>
                <button type="button" class="answer-button" id="learning-answer">{{ $state['revealed'] ? 'Je connais ce mot' : 'Je ne sais pas' }}</button>
            </div>
        </div>
        <div class="game-bottom"><span id="learning-difficulty">{{ $state['card']['difficulty'] ?? '' }}</span><span>Italien → Français</span></div>
    </div>
    <div class="empty-state" id="learning-complete" @if ($state['card']) hidden @endif role="status">
        <h1>Tout est à jour !</h1><p>Aucun mot inconnu ou avec des erreurs ne reste à apprendre.</p>
        <p>Les mots marqués comme connus ne seront plus proposés ici, sauf en cas de nouvelle erreur dans le jeu.</p>
    </div>
    <p id="learning-error" class="error" role="alert" hidden></p>
    <a class="button quiet" href="{{ route('home') }}">Revenir à mes cartes</a>
    <noscript><p class="error">Activez JavaScript pour retourner les cartes et enregistrer les mots connus.</p></noscript>
</div>
<script type="application/json" id="learning-state">{!! json_encode($state, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection
