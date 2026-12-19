(() => {
    const searchForm = document.querySelector('#search-form');
    if (searchForm) {
        const input = document.querySelector('#search');
        const sort = document.querySelector('#sort-value');
        const results = document.querySelector('#card-results');
        const status = document.querySelector('#search-status');
        let timer, controller;
        let requestVersion = 0;
        async function search(url) {
            controller?.abort();
            controller = new AbortController();
            const version = ++requestVersion;
            const target = url ? new URL(url, location.origin) : new URL(searchForm.action);
            if (!url) {
                if (input.value.trim().length >= 3) target.searchParams.set('q', input.value.trim());
                target.searchParams.set('sort', sort.value);
            }
            results.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(target, { headers: { 'X-Flipit-Partial': '1' }, signal: controller.signal });
                if (!response.ok) throw new Error('Recherche indisponible. Réessayez.');
                const html = await response.text();
                if (version !== requestVersion) return;
                results.innerHTML = html;
                history.replaceState(null, '', target);
                status.textContent = results.querySelector('.list-footer > span')?.textContent || 'Aucune carte trouvée.';
            } catch (error) {
                if (error.name !== 'AbortError') status.textContent = error.message;
            } finally {
                if (version === requestVersion) results.removeAttribute('aria-busy');
            }
        }
        input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => search(), 250); });
        searchForm.addEventListener('submit', event => { event.preventDefault(); clearTimeout(timer); search(); });
        const errorSort = document.querySelector('#error-sort-button');
        function updateSortButtons() {
            document.querySelector('#sort-label').textContent = sort.value === 'date' ? 'Date' : 'A–Z';
            document.querySelector('#sort-button').setAttribute('aria-label', sort.value === 'date' ? 'Tri par date d’ajout. Trier par ordre alphabétique' : 'Tri alphabétique. Trier par date d’ajout');
            if (errorSort) {
                errorSort.setAttribute('aria-pressed', String(sort.value.startsWith('errors_')));
                const label = sort.value === 'errors_desc' ? 'Trier par taux d’erreur croissant' : 'Trier par taux d’erreur décroissant';
                errorSort.setAttribute('aria-label', label);
                errorSort.title = label;
            }
        }
        document.querySelector('#sort-button').addEventListener('click', () => {
            sort.value = sort.value === 'alpha' ? 'date' : 'alpha';
            updateSortButtons();
            clearTimeout(timer); search();
        });
        errorSort?.addEventListener('click', () => {
            sort.value = sort.value === 'errors_desc' ? 'errors_asc' : 'errors_desc';
            updateSortButtons();
            clearTimeout(timer); search();
        });
        results.addEventListener('click', event => {
            const link = event.target.closest('.pagination a');
            if (link) { event.preventDefault(); search(link.href); }
        });
    }
    const deleteDialog = document.querySelector('#delete-dialog');
    if (deleteDialog) {
        document.addEventListener('click', event => {
            const button = event.target.closest('[data-delete-url]');
            if (!button) return;
            document.querySelector('#delete-name').textContent = button.dataset.deleteName;
            document.querySelector('#delete-form').action = button.dataset.deleteUrl;
            deleteDialog.showModal();
        });
        document.querySelector('[data-close-dialog]').addEventListener('click', () => deleteDialog.close());
    }
    const game = document.querySelector('#game');
    if (!game) return;
    let state = JSON.parse(document.querySelector('#game-state').textContent);
    let busy = false;
    let unknownFeedback = false;
    let stopped = false;
    const face = document.querySelector('#flip-card');
    const negative = document.querySelector('#negative-answer');
    const stop = document.querySelector('#stop-game');
    const errorBox = document.querySelector('#game-error');
    function render() {
        if (!state.card) { finish(); return; }
        document.querySelector('#flashcard').dataset.side = state.revealed ? 'italian' : 'french';
        document.querySelector('#card-language').textContent = state.revealed ? 'ITALIEN' : 'FRANÇAIS';
        const word = document.querySelector('#card-word');
        word.textContent = state.revealed ? state.card.italian : state.card.french;
        word.lang = state.revealed ? 'it' : 'fr';
        document.querySelector('#flip-hint span').textContent = state.revealed ? 'J’ai trouvé · carte suivante' : 'Touchez pour retourner';
        document.querySelector('#answered').textContent = state.answered;
        document.querySelector('#card-difficulty').textContent = state.card.difficulty;
        negative.textContent = state.revealed ? 'Je me suis trompé' : 'Je ne sais pas';
        negative.hidden = false;
        face.setAttribute('aria-label', state.revealed ? `${state.card.italian}. Bonne réponse, passer à la suivante` : `${state.card.french}. Afficher la traduction`);
    }
    async function request(url, data = {}) {
        const response = await fetch(url, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: JSON.stringify(data),
        });
        if (!response.ok) {
            if (response.status === 401 || response.status === 419) throw new Error('Votre connexion a expiré. Rechargez la page pour vous reconnecter.');
            if (response.status === 409 || response.status === 404) throw new Error('Cette carte a changé ou a déjà été jouée. Rechargez la page pour continuer.');
            throw new Error('Impossible d’enregistrer votre réponse. Vérifiez votre connexion et réessayez.');
        }
        return response.json();
    }
    async function action(callback) {
        if (busy || stopped) return;
        busy = true;
        face.disabled = negative.disabled = stop.disabled = true;
        errorBox.hidden = true;
        try { await callback(); }
        catch (error) { errorBox.textContent = error.message; errorBox.hidden = false; }
        finally { busy = false; face.disabled = negative.disabled = stop.disabled = stopped; }
    }
    async function answer(result) {
        const data = await request(game.dataset.answer, { card_id: state.card.id, turn: state.turn, result });
        state = data.next;
        if (result === 'unknown') {
            unknownFeedback = true;
            document.querySelector('#flashcard').dataset.side = 'italian';
            document.querySelector('#card-language').textContent = 'À RETENIR · ITALIEN';
            const word = document.querySelector('#card-word');
            word.textContent = data.translation; word.lang = 'it';
            document.querySelector('#flip-hint span').textContent = 'Touchez pour continuer';
            face.setAttribute('aria-label', `${data.translation}. Passer à la carte suivante`);
            document.querySelector('#answered').textContent = state.answered;
            negative.hidden = true;
        } else render();
    }
    face.addEventListener('click', () => action(async () => {
        if (unknownFeedback) { unknownFeedback = false; render(); return; }
        if (state.revealed) await answer('correct');
        else { state = await request(game.dataset.reveal, { card_id: state.card.id, turn: state.turn }); render(); }
    }));
    negative.addEventListener('click', () => action(() => answer(state.revealed ? 'wrong' : 'unknown')));
    async function finish() {
        const result = await request(game.dataset.stop);
        stopped = true;
        if (result.score === null) { location.assign(game.dataset.home); return; }
        document.querySelector('#score-value').textContent = `${result.score} %`;
        document.querySelector('#score-detail').textContent = `${result.correct} bonnes réponses sur ${result.answered} cartes.`;
        document.querySelector('#score-dialog').showModal();
    }
    stop.addEventListener('click', () => action(finish));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !document.querySelector('#score-dialog').open) { event.preventDefault(); action(finish); }
        if (event.code === 'Space' && event.target === document.body) { event.preventDefault(); face.click(); }
    });
    document.querySelector('#score-dialog').addEventListener('cancel', event => { event.preventDefault(); location.assign(game.dataset.home); });
    render();
})();
