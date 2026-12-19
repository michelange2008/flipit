<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCarteRequest;
use App\Models\CardProgress;
use App\Models\Carte;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CarteController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim(mb_substr((string) $request->query('q', ''), 0, 100));

        $sort = in_array($request->query('sort'), ['date', 'errors_desc', 'errors_asc'], true) ? $request->query('sort') : 'alpha';
        if (str_starts_with($sort, 'errors_') && ! $request->user()) {
            $sort = 'alpha';
        }
        $cards = Carte::query();
        if (mb_strlen($query) >= 3) {
            $cards->where(function ($builder) use ($query): void {
                $builder->where('french', 'like', '%'.$query.'%')->orWhere('italian', 'like', '%'.$query.'%');
            });
        }
        if (str_starts_with($sort, 'errors_')) {
            $cards->select('cartes.*')->selectSub(
                CardProgress::selectRaw('1.0 * error_count / NULLIF(answer_count, 0)')
                    ->whereColumn('carte_id', 'cartes.id')
                    ->where('user_id', $request->user()->id)->limit(1),
                'error_ratio'
            )->orderByRaw('error_ratio IS NULL')->orderBy('error_ratio', $sort === 'errors_desc' ? 'desc' : 'asc')
                ->alphabetical();
        } elseif ($sort === 'date') {
            $cards->orderByDesc('created_at')->orderByDesc('id');
        } else {
            $cards->alphabetical();
        }
        $cards = $cards->paginate(30)->withQueryString();
        $progressByCard = $request->user()
            ? CardProgress::where('user_id', $request->user()->id)->whereIn('carte_id', $cards->pluck('id'))->get()->keyBy('carte_id')
            : collect();
        $data = ['progressByCard' => $progressByCard, 'cards' => $cards, 'query' => $query, 'sort' => $sort, 'total' => Carte::count()];

        return view($request->header('X-Flipit-Partial') ? 'cards.list' : 'cards.index', $data);
    }

    public function create(): View
    {
        return view('cards.form', ['card' => new Carte(['difficulty' => 'hard'])]);
    }

    public function store(SaveCarteRequest $request): RedirectResponse
    {
        Carte::create($request->validated());

        return redirect()->route('home')->with('status', 'La carte a été ajoutée.');
    }

    public function edit(Carte $carte): View
    {
        return view('cards.form', ['card' => $carte]);
    }

    public function update(SaveCarteRequest $request, Carte $carte): RedirectResponse
    {
        DB::transaction(function () use ($request, $carte): void {
            $changed = $carte->unknown !== $request->boolean('unknown');
            $carte->update($request->validated());
            if ($changed) {
                CardProgress::updateOrCreate(['user_id' => $request->user()->id, 'carte_id' => $carte->id], [
                    'needs_review' => $carte->unknown, 'last_result' => $carte->unknown ? 'unknown' : null,
                ]);
            }
        });

        return redirect()->route('home')->with('status', 'La carte a été modifiée.');
    }

    public function destroy(Carte $carte): RedirectResponse
    {
        $carte->delete();

        return redirect()->route('home')->with('status', 'La carte a été supprimée.');
    }
}
