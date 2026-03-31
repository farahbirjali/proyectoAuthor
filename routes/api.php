<?php
use Src\Author\UI\Controllers\CreateAuthorController;
use Src\Author\UI\Controllers\GetAllAuthorController;
use Src\Author\UI\Controllers\GetAllPostsByAuthorController;
use Src\Author\UI\Controllers\DeleteAuthorController;
use Src\Post\UI\Controllers\CreatePostController;
use Src\Post\UI\Controllers\GetAllPostController;
use Src\Post\UI\Controllers\GetAllCommentsByPostController;
use Src\Post\UI\Controllers\DeletePostController;
use Src\Comment\UI\Controllers\CreateCommentController;
use Src\Comment\UI\Controllers\GetAllCommentController;
use Src\Comment\UI\Controllers\DeleteCommentController;

// Authors
Route::post('/authors',                      CreateAuthorController::class);
Route::get('/authors',                       GetAllAuthorController::class);
Route::get('/authors/{authorId}/posts',      GetAllPostsByAuthorController::class);
Route::delete('/authors/{id}',               DeleteAuthorController::class);

// Posts
Route::post('/posts',                        CreatePostController::class);
Route::get('/posts',                         GetAllPostController::class);
Route::get('/posts/{postId}/comments',       GetAllCommentsByPostController::class);
Route::delete('/posts/{id}',                 DeletePostController::class);

// Comments
Route::post('/comments',                     CreateCommentController::class);
Route::get('/comments',                      GetAllCommentController::class);
Route::delete('/comments/{id}',              DeleteCommentController::class);