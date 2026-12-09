<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Article;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScreeningController extends Controller
{
    private function getUserRole(Project $project, $userId)
    {
        if ($project->owner_id === $userId) return 'owner';
        $member = $project->team()->where('user_id', $userId)->first();
        return $member ? $member->pivot->role : null;
    }

    public function index(Request $request, Project $project)
    {
        $userId = auth()->id();
        $role = $this->getUserRole($project, $userId);

        if (!$role) {
            abort(403, __('projects.screening.errors.access_denied'));
        }

        $currentFilter = $request->query('filter', 'pending');

        // 1. Query base filtrada pela perspectiva INDIVIDUAL do pesquisador (Blind Screening)
        $query = $project->articles()->with(['votes.user:id,name']);

        if ($currentFilter === 'pending') {
            // Pendentes PARA ESTE USUÁRIO (ele ainda não deu voto normal neste artigo, e o artigo não foi resolvido por um admin)
            $query->whereDoesntHave('votes', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('is_resolution', false);
            })->whereDoesntHave('votes', function ($q) {
                $q->where('is_resolution', true);
            });
        } elseif ($currentFilter === 'included') {
            // Artigos que ESTE USUÁRIO aceitou
            $query->whereHas('votes', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('is_resolution', false)->where('vote', 'included');
            });
        } elseif ($currentFilter === 'excluded') {
            // Artigos que ESTE USUÁRIO rejeitou
            $query->whereHas('votes', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('is_resolution', false)->where('vote', 'excluded');
            });
        } elseif ($currentFilter === 'conflict') {
            // Conflitos globais do projeto (visão compartilhada para desempate)
            $query->where('status', 'conflict');
        }
        // Se $currentFilter === 'all', retorna todos os artigos do projeto sem filtro

        $articles = $query->paginate(5)->withQueryString();

        // 2. Garante o cegamento (Blind): oculta os votos dos colegas se o usuário logado ainda não votou neste artigo
        $articles->getCollection()->transform(function ($article) use ($userId) {
            $userHasVoted = $article->votes->contains(fn($v) => $v->user_id === $userId && !$v->is_resolution);
            $hasResolution = $article->votes->contains(fn($v) => $v->is_resolution);

            if (!$userHasVoted && !$hasResolution) {
                $article->setRelation('votes', collect([]));
            }

            return $article;
        });

        // 3. Estatísticas individuais do pesquisador + conflitos globais
        $stats = [
            'total' => $project->articles()->count(),
            'pending' => $project->articles()
                ->whereDoesntHave('votes', fn($q) => $q->where('user_id', $userId)->where('is_resolution', false))
                ->whereDoesntHave('votes', fn($q) => $q->where('is_resolution', true))
                ->count(),
            'included' => $project->articles()
                ->whereHas('votes', fn($q) => $q->where('user_id', $userId)->where('is_resolution', false)->where('vote', 'included'))
                ->count(),
            'excluded' => $project->articles()
                ->whereHas('votes', fn($q) => $q->where('user_id', $userId)->where('is_resolution', false)->where('vote', 'excluded'))
                ->count(),
            'conflict' => $project->articles()->where('status', 'conflict')->count(),
        ];

        return Inertia::render('Projects/Screening', [
            'project' => $project,
            'articles' => $articles,
            'stats' => $stats,
            'currentFilter' => $currentFilter,
            'currentUserRole' => $role,
        ]);
    }

    public function updateStatus(Request $request, Article $article)
    {
        $userId = auth()->id();
        $role = $this->getUserRole($article->project, $userId);
        if (!$role) abort(403);

        $validated = $request->validate([
            'status' => 'required|in:pending,included,excluded',
            'is_resolution' => 'boolean',
        ]);

        $isResolution = $request->input('is_resolution', false);

        if ($isResolution && !in_array($role, ['owner', 'admin'])) {
            abort(403, __('projects.screening.errors.admin_only_resolution'));
        }

        // 1. Grava ou remove o voto individual
        if ($validated['status'] === 'pending') {
            $article->votes()
                ->where('user_id', $userId)
                ->where('is_resolution', $isResolution)
                ->delete();
        } else {
            $article->votes()->updateOrCreate(
                ['user_id' => $userId, 'is_resolution' => $isResolution],
                ['vote' => $validated['status']]
            );
        }

        // 2. Recalcula o status global do artigo (usado para o Codebook, Dashboard e aba Conflitos)
        $resolutionVote = $article->votes()->where('is_resolution', true)->latest()->first();

        if ($resolutionVote) {
            $article->update(['status' => $resolutionVote->vote]);
        } else {
            $votes = $article->votes()->where('is_resolution', false)->pluck('vote');

            if ($votes->contains('included') && $votes->contains('excluded')) {
                $article->update(['status' => 'conflict']);
            } elseif ($votes->isNotEmpty()) {
                $article->update(['status' => $votes->first()]);
            } else {
                $article->update(['status' => 'pending']);
            }
        }

        $article->project->syncStatus();

        return back();
    }
}