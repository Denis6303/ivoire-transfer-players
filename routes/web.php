<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\ClientAuthController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Site public
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/'.config('app.locale', 'fr'));
});

$supportedLocales = config('ivoiretransferplayers.supported_locales', ['fr', 'en']);
$localePattern = implode('|', $supportedLocales);

$sectionPages = [
    'news.mercato' => 'actualites/mercato',
    'news.briefs' => 'actualites/breves',
    'news.dossiers' => 'actualites/dossiers',
    'transfers.official' => 'transferts/officialises',
    'transfers.rumors' => 'transferts/rumeurs',
    'transfers.loans' => 'transferts/prets',
    'clubs.ligue1' => 'clubs/ligue-1',
    'clubs.ligue2' => 'clubs/ligue-2',
    'clubs.history' => 'clubs/historique',
    'players.profiles' => 'joueurs/profils',
    'players.prospects' => 'joueurs/top-prospects',
    'players.agents' => 'joueurs/agents',
    'international.departures' => 'international/departs',
    'international.returns' => 'international/retours',
    'stats.top10' => 'statistiques/top-10-transferts',
    'stats.balance' => 'statistiques/bilan-mercato',
    'community.forum' => 'communaute/forum',
    'community.scouts' => 'communaute/recruteurs',
];

Route::prefix('{locale}')
    ->where(['locale' => $localePattern])
    ->group(function () use ($sectionPages) {
        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::view('/a-propos', 'front.about')->name('about');
        Route::view('/contact', 'front.contact')->name('contact');

        foreach ($sectionPages as $routeName => $path) {
            $titleKeyMap = [
                'news.mercato' => 'nav.news_mercato',
                'news.briefs' => 'nav.news_briefs',
                'news.dossiers' => 'nav.news_dossiers',
                'transfers.official' => 'nav.transfers_official',
                'transfers.rumors' => 'nav.transfers_rumors',
                'transfers.loans' => 'nav.transfers_loans',
                'clubs.ligue1' => 'nav.clubs_ligue1',
                'clubs.ligue2' => 'nav.clubs_ligue2',
                'clubs.history' => 'nav.clubs_history',
                'players.profiles' => 'nav.players_profiles',
                'players.prospects' => 'nav.players_prospects',
                'players.agents' => 'nav.players_agents',
                'international.departures' => 'nav.international_departures',
                'international.returns' => 'nav.international_returns',
                'stats.top10' => 'nav.stats_top10',
                'stats.balance' => 'nav.stats_balance',
                'community.forum' => 'nav.community_forum',
                'community.scouts' => 'nav.community_scouts',
            ];

            Route::view($path, 'front.pages.placeholder', [
                'pageTitleKey' => $titleKeyMap[$routeName],
            ])->name($routeName);
        }

        Route::middleware('guest')->group(function () {
            Route::get('/connexion', [ClientAuthController::class, 'showLogin'])->name('login');
            Route::post('/connexion', [ClientAuthController::class, 'login'])->name('login.post');
            Route::get('/inscription', [ClientAuthController::class, 'showRegister'])->name('register');
            Route::post('/inscription', [ClientAuthController::class, 'register'])->name('register.post');
        });

        Route::post('/deconnexion', [ClientAuthController::class, 'logout'])->middleware('auth')->name('logout');

        Route::fallback(function () {
            return response()->view('errors.404', [], 404);
        });
    });

/*
|--------------------------------------------------------------------------
| Authentification admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
        Route::get('/register', [AdminAuthController::class, 'showRegister'])->name('admin.register');
        Route::post('/register', [AdminAuthController::class, 'register'])->name('admin.register.post');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('admin.logout');
});
