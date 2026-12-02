<?php

use App\Http\Controllers\ArticleImportController;
use App\Http\Controllers\CodingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTeamController;
use App\Http\Controllers\ScreeningController;
use App\Models\Project;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Rota Pública
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

/*|--------------------------------------------------------------------------
| Rota de Alteração de Idioma
|--------------------------------------------------------------------------
| Esta rota permite que o usuário altere o idioma da interface do PeerCorpus.
| O idioma selecionado é armazenado na sessão e, se o usuário estiver logado,
| também é salvo no banco de dados para persistência entre sessões.
*/

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'string', 'in:' . implode(',', SetLocale::SUPPORTED)],
    ]);

    $locale = $validated['locale'];
    $request->session()->put('locale', $locale);

    if ($request->user()) {
        $request->user()->update(['locale' => $locale]);
    }

    // Persiste por 1 ano (525600 minutos) para sobreviver ao logout / nova sessão
    return back()->withCookie(cookie('locale', $locale, 60 * 24 * 365));
})->name('locale.update');

/*
|--------------------------------------------------------------------------
| Rotas Autenticadas (Sem exigência de verificação de e-mail)
|--------------------------------------------------------------------------
| Mantemos o perfil acessível mesmo antes da verificação para permitir
| que o usuário ajuste seus dados cadastrais ou consulte o status da conta.
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Rotas da Aplicação (Exigem Login + E-mail Verificado)
|--------------------------------------------------------------------------
| Todas as áreas de trabalho da revisão sistemática ficam protegidas pelo
| middleware `verified`, garantindo que apenas contas confirmadas acessem
| projetos, importações, triagem colaborativa e codificação.
*/

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard com os projetos recentes do usuário (dono ou membro da equipe)
    Route::get('/dashboard', function (Request $request) {
        $userId = $request->user()->id;

        $recentProjects = Project::where('owner_id', $userId)
            ->orWhereHas('team', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->withCount('articles')
            ->latest()
            ->take(4)
            ->get();

        $totalProjects = Project::where('owner_id', $userId)
            ->orWhereHas('team', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->count();

        return Inertia::render('Dashboard', [
            'recentProjects' => $recentProjects,
            'totalProjects' => $totalProjects,
        ]);
    })->name('dashboard');

    // CRUD de Projetos
    Route::resource('projects', ProjectController::class);

    // Importação de referências (.RIS) em lotes
    Route::post('/projects/{project}/import/upload', [ArticleImportController::class, 'uploadFile'])->name('projects.import.upload');
    Route::post('/projects/{project}/import/process', [ArticleImportController::class, 'processBatch'])->name('projects.import.process');

    // Triagem (Screening) e registro de votos / resolução de conflitos
    Route::get('/projects/{project}/screening', [ScreeningController::class, 'index'])->name('projects.screening');
    Route::put('/articles/{article}/status', [ScreeningController::class, 'updateStatus'])->name('articles.status.update');

    // Gestão de Equipe e Convites por E-mail
    Route::get('/projects/{project}/team', [ProjectTeamController::class, 'index'])->name('projects.team.index');
    Route::post('/projects/{project}/team', [ProjectTeamController::class, 'store'])->name('projects.team.store');
    Route::put('/projects/{project}/team/{user}', [ProjectTeamController::class, 'update'])->name('projects.team.update');
    Route::delete('/projects/{project}/team/{user}', [ProjectTeamController::class, 'destroy'])->name('projects.team.destroy');
    Route::delete('/projects/{project}/invitations/{invitation}', [ProjectTeamController::class, 'destroyInvitation'])->name('projects.invitations.destroy');

    // Codificação Qualitativa (Codebook e Tags)
    Route::get('/projects/{project}/coding', [CodingController::class, 'index'])->name('projects.coding');
    Route::post('/projects/{project}/tags', [CodingController::class, 'storeTag'])->name('projects.tags.store');
    Route::post('/articles/{article}/tags/toggle', [CodingController::class, 'toggleTag'])->name('articles.tags.toggle');
});

require __DIR__.'/auth.php';