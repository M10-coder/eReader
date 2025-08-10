<?php


use Modules\Author\Providers\AuthorServiceProvider;
use Modules\Book\Providers\BookServiceProvider;

return [
    App\Providers\AppServiceProvider::class,
    \Modules\Tag\Providers\TagServiceProvider::class,
    AuthorServiceProvider::class,
    BookServiceProvider::class,
    \Modules\Permission\Providers\PermissionServiceProvider::class,
];
