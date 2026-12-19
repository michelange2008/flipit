@extends('layout')
@section('title', 'Révision')
@section('body-class', 'game-page')
@section('no-header', 'yes')
@section('no-footer', 'yes')
@section('content')
    <div id="game" data-reveal="{{ route('game.reveal', $game) }}" data-answer="{{ route('game.answer', $game) }}"
        data-stop="{{ route('game.stop', $game) }}" data-home="{{ route('home') }}">
        <div class="game-top"><span class="brand">Flip<span>’</span>It<span class="brand-dot">.</span></span><span
                class="game-count"><span id="answered">{{ $state['answered'] }}</span> cartes révisées</span></div>
        <div class="game-instruction">
            <p class="eyebrow">À VOUS DE JOUER</p>
            <p>Dites-le en italien, puis retournez la carte.</p>
        </div>
        <div class="flashcard" id="flashcard" data-side="{{ $state['revealed'] ? 'italian' : 'french' }}">
            <button id="flip-card" class="card-face" type="button"><span class="card-language"
                    id="card-language">FRANÇAIS</span><span id="card-word"
                    class="card-word">{{ $state['card']['french'] }}</span><span class="flip-hint" id="flip-hint"><x-icon
                        name="flip" /><span>Touchez pour retourner</span></span></button>
            <div class="card-controls"><button class="escape-button" id="stop-game"
                    aria-label="Terminer la session (Échap)">Esc</button><button class="answer-button"
                    id="negative-answer">Je ne sais pas</button></div>
        </div>
        <div class="game-bottom"><span id="card-difficulty">{{ $state['card']['difficulty'] }}</span><span>Un mot après
                l’autre.</span></div>
        <p id="game-error" class="error" role="alert" hidden></p>
        <p class="keyboard-help">Espace pour retourner · Échap pour terminer</p>
    </div>
    <dialog id="score-dialog" class="modal score-modal">
        <p class="eyebrow">SESSION TERMINÉE</p>
        <h1>Bien joué !</h1>
        <div id="score-value" class="score-value"></div>
        <p id="score-detail" class="muted"></p>
        <p id="score-message">Chaque révision compte.</p>
        <div class="form-actions">
            <form action="{{ route('game.start') }}" method="post">@csrf<button class="button primary"><x-icon
                        name="play" />Rejouer</button></form><a class="button quiet" href="{{ route('home') }}">Mes
                cartes</a>
        </div>
    </dialog>
    <script type="application/json" id="game-state">{!! json_encode($state, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection
