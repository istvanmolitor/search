<?php

return [
    /*
     * Az alapértelmezett searcher osztály, ha egy modellhez nincs specifikus hozzárendelés.
     */
    'default' => \Molitor\Search\Searchers\DefaultSearcher::class,

    /*
     * Model osztály => Searcher osztály hozzárendelések.
     *
     * Példa:
     * \App\Models\Post::class => \App\Search\PostSearcher::class,
     */
    'searchers' => [
        // ModelClass::class => SearcherClass::class,
    ],
];
