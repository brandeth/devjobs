<?php

/*
|--------------------------------------------------------------------------
| Blocked words
|--------------------------------------------------------------------------
|
| Words that can't appear in company names, websites or job posts
| (App\Rules\NoBlockedWords). Matching is whole-word and ignores case and
| common letter swaps. End an entry with "*" to also match longer words
| that start with it. Add to the list as needed.
|
*/

return [

    'words' => [
        // Profanity
        'fuck*', 'motherfuck*', 'shit*', 'bullshit*', 'bitch*', 'cunt*', 'asshole*', 'arsehole*',
        'bastard*', 'dick', 'dicks', 'dickhead*', 'cock', 'cocks', 'cocksucker*', 'pussy', 'pussies',
        'twat*', 'wanker*', 'prick', 'pricks',

        // Sexual content
        'porn*', 'xxx', 'slut*', 'whore*', 'nude', 'nudes', 'escort', 'escorts', 'onlyfans',

        // Slurs
        'nigger*', 'nigga*', 'faggot*', 'fag', 'fags', 'retard', 'retards', 'retarded',
        'kike*', 'spic', 'spics', 'chink', 'chinks', 'tranny', 'trannies',

        // Common spam
        'viagra', 'cialis', 'casino*', 'crypto giveaway',
    ],

];
