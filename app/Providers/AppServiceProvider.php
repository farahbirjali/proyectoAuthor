<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Author\Application\Ports\AuthorRepositoryPort;
use Src\Post\Application\Ports\PostPort;
use Src\Comment\Application\Ports\CommentPort;
use Src\Author\Infrastructure\Repositories\AuthorPostgresRepository;
use Src\Post\Infrastructure\Repositories\PostPostgresRepository;
use Src\Comment\Infrastructure\Repositories\CommentPostgresRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AuthorRepositoryPort::class,
        AuthorPostgresRepository::class);

        $this->app->bind(PostPort::class,
        PostPostgresRepository::class);

        $this->app->bind(CommentPort::class,
        CommentPostgresRepository::class);
    }

    public function boot(): void {}
}
