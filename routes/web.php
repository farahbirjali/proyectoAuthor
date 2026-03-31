<?php
use Illuminate\Support\Facades\Route;
use Src\Author\Application\UseCases\GetAllAuthorsUseCase;
use Src\Post\Application\UseCases\GetAllPostsUseCase;
use Src\Comment\Application\UseCases\GetAllCommentsUseCase;

Route::get('/', function (
    GetAllAuthorsUseCase  $authors,
    GetAllPostsUseCase    $posts,
    GetAllCommentsUseCase $comments
) {
    return view('dashboard', [
        'authors'  => $authors->execute(),
        'posts'    => $posts->execute(),
        'comments' => $comments->execute(),
    ]);
});