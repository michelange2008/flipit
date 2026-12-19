@extends('layout')
@section('content')
<section aria-labelledby="collection-title">
<div class="section-heading"><div><h2 id="collection-title">Mes cartes <span class="count">{{ $total }}</span></h2><p class="muted">Votre vocabulaire, prêt à être révisé.</p></div>@auth<form action="{{ route('learning.start') }}" method="post">@csrf<button class="button primary">Apprendre</button></form>@endauth</div>
<form id="search-form" action="{{ route('home') }}" method="get" class="search-bar" role="search">
<label class="search-field"><x-icon name="search"/><span class="sr-only">Rechercher en français ou en italien</span><input id="search" name="q" type="search" maxlength="100" value="{{ $query }}" placeholder="Un mot en français ou en italien…" autocomplete="off" aria-describedby="search-help"></label>
<input type="hidden" name="sort" value="{{ $sort }}" id="sort-value">
<button class="button sort-button" id="sort-button" type="button" title="Changer le tri" aria-label="{{ $sort === 'date' ? 'Tri par date d’ajout. Trier par ordre alphabétique' : 'Tri alphabétique. Trier par date d’ajout' }}"><x-icon name="sort"/><span id="sort-label">{{ $sort === 'date' ? 'Date' : 'A–Z' }}</span></button>
@auth
<button class="button error-sort-button" id="error-sort-button" type="button" aria-pressed="{{ str_starts_with($sort, 'errors_') ? 'true' : 'false' }}" title="{{ $sort === 'errors_desc' ? 'Trier par taux d’erreur croissant' : 'Trier par taux d’erreur décroissant' }}" aria-label="{{ $sort === 'errors_desc' ? 'Trier par taux d’erreur croissant' : 'Trier par taux d’erreur décroissant' }}"><span aria-hidden="true">?</span></button>
<noscript><a href="{{ route('home', ['q' => $query, 'sort' => 'errors_desc']) }}">Trier par erreurs</a></noscript>
@endauth
<a class="button primary add-card-icon" href="{{ route('cards.create') }}" aria-label="Ajouter une carte" title="Ajouter une carte"><x-icon name="plus"/></a>
<noscript><button class="button quiet">Rechercher</button><a href="{{ route('home', ['sort' => $sort === 'alpha' ? 'date' : 'alpha']) }}">Changer le tri</a></noscript>
</form>
<p id="search-help" class="search-help">Recherche à partir de 3 caractères.</p>
<p id="search-status" class="sr-only" role="status" aria-live="polite"></p>
<div id="card-results">@include('cards.list')</div>
</section>
<dialog id="delete-dialog" class="modal"><form method="dialog"><button class="icon-button modal-close" aria-label="Annuler"><x-icon name="close"/></button></form><p class="eyebrow">SUPPRIMER UNE CARTE</p><h2>On retire ce mot ?</h2><p id="delete-name" class="delete-name"></p><p class="muted">La carte et son historique de révision seront supprimés.</p><form id="delete-form" method="post">@csrf @method('DELETE')<div class="form-actions"><button class="button danger">Supprimer</button><button type="button" class="button quiet" data-close-dialog>Annuler</button></div></form></dialog>
@endsection
