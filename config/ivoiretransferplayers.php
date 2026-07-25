<?php

return [
    'site_name' => env('APP_NAME', 'ivoiretransferplayers'),
    'default_locale' => env('APP_LOCALE', 'fr'),
    'supported_locales' => ['fr', 'en'],
    'items_per_page' => 12,

    'social' => [
        'facebook' => ['url' => env('SOCIAL_FACEBOOK_URL', '#')],
        'twitter' => ['url' => env('SOCIAL_TWITTER_URL', '#')],
        'instagram' => ['url' => env('SOCIAL_INSTAGRAM_URL', '#')],
        'youtube' => ['url' => env('SOCIAL_YOUTUBE_URL', '#')],
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigation principale (mercato football ivoirien)
    |--------------------------------------------------------------------------
    */
    'main_navigation' => [
        [
            'label' => 'nav.news',
            'active' => 'news.*',
            'children' => [
                ['label' => 'nav.news_mercato', 'route' => 'news.mercato'],
                ['label' => 'nav.news_briefs', 'route' => 'news.briefs'],
                ['label' => 'nav.news_dossiers', 'route' => 'news.dossiers'],
            ],
        ],
        [
            'label' => 'nav.transfers',
            'active' => 'transfers.*',
            'children' => [
                ['label' => 'nav.transfers_official', 'route' => 'transfers.official'],
                ['label' => 'nav.transfers_rumors', 'route' => 'transfers.rumors'],
                ['label' => 'nav.transfers_loans', 'route' => 'transfers.loans'],
            ],
        ],
        [
            'label' => 'nav.clubs',
            'active' => 'clubs.*',
            'children' => [
                ['label' => 'nav.clubs_ligue1', 'route' => 'clubs.ligue1'],
                ['label' => 'nav.clubs_ligue2', 'route' => 'clubs.ligue2'],
                ['label' => 'nav.clubs_history', 'route' => 'clubs.history'],
            ],
        ],
        [
            'label' => 'nav.players',
            'active' => 'players.*',
            'children' => [
                ['label' => 'nav.players_profiles', 'route' => 'players.profiles'],
                ['label' => 'nav.players_prospects', 'route' => 'players.prospects'],
                ['label' => 'nav.players_agents', 'route' => 'players.agents'],
            ],
        ],
        [
            'label' => 'nav.international',
            'active' => 'international.*',
            'children' => [
                ['label' => 'nav.international_departures', 'route' => 'international.departures'],
                ['label' => 'nav.international_returns', 'route' => 'international.returns'],
            ],
        ],
        [
            'label' => 'nav.stats',
            'active' => 'stats.*',
            'children' => [
                ['label' => 'nav.stats_top10', 'route' => 'stats.top10'],
                ['label' => 'nav.stats_balance', 'route' => 'stats.balance'],
            ],
        ],
        [
            'label' => 'nav.community',
            'active' => 'community.*',
            'children' => [
                ['label' => 'nav.community_forum', 'route' => 'community.forum'],
                ['label' => 'nav.community_scouts', 'route' => 'community.scouts'],
            ],
        ],
    ],
];
