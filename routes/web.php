<?php

use App\Blog\Posts;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn (Posts $posts) => Inertia::render('Home', [
    'posts' => $posts->listing(),
]))->name('home');

Route::get('/sobre', fn () => Inertia::render('About'))->name('about');

Route::get('/artigos/{slug}', function (string $slug, Posts $posts) {
    $post = $posts->find($slug);
    abort_if($post === null, 404);

    return Inertia::render('Post', ['post' => $post]);
})->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('posts.show');
