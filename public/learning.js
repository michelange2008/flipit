(() => {
    const root = document.querySelector('#learning');
    if (!root) return;
    let state = JSON.parse(document.querySelector('#learning-state').textContent);
    let busy = false;
    const flip = document.querySelector('#learning-flip');
    const answer = document.querySelector('#learning-answer');
    const later = document.querySelector('#learning-later');
    const error = document.querySelector('#learning-error');
    const render = () => {
        document.querySelector('#learning-card-area').hidden = !state.card;
        document.querySelector('#learning-complete').hidden = !!state.card;
        document.querySelector('#learning-count').textContent = `${state.remaining} à apprendre`;
        flip.disabled = busy || state.revealed;
        answer.disabled = busy;
        later.disabled = busy;
        if (!state.card) return;
        document.querySelector('#learning-card').dataset.side = state.revealed ? 'french' : 'italian';
        document.querySelector('#learning-language').textContent = state.revealed ? 'FRANÇAIS' : 'ITALIEN';
        document.querySelector('#learning-word').textContent = state.revealed ? state.card.french : state.card.italian;
        document.querySelector('#learning-hint').textContent = state.revealed ? 'Vous connaissez ce mot ?' : 'Touchez pour afficher le français';
        document.querySelector('#learning-difficulty').textContent = state.card.difficulty;
        answer.textContent = state.revealed ? 'Je connais ce mot' : 'Je ne sais pas';
        later.hidden = !state.revealed;
    };
    const act = async (action) => {
        if (busy || !state.card) return;
        busy = true;
        error.hidden = true;
        render();
        try {
            const response = await fetch(root.dataset.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json', 'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ action, turn: state.turn, card_id: state.card.id }),
            });
            if (!response.ok) {
                if ([401, 419].includes(response.status)) throw new Error('Votre session a expiré. Rechargez la page pour vous reconnecter.');
                if (response.status === 409) throw new Error('Cette carte a changé. Rechargez la page pour continuer.');
                throw new Error('Impossible d’enregistrer votre réponse. Réessayez.');
            }
            state = await response.json();
        } catch (failure) {
            error.textContent = failure.message || 'Connexion interrompue. Réessayez.';
            error.hidden = false;
        } finally {
            busy = false;
            render();
            if (!error.hidden) return;
            if (state.card) (state.revealed ? answer : flip).focus();
        }
    };
    flip.addEventListener('click', () => act('reveal'));
    answer.addEventListener('click', () => act(state.revealed ? 'known' : 'reveal'));
    later.addEventListener('click', () => act('later'));
    render();
})();
