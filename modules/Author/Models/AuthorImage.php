<?php

namespace Modules\Author\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Book\Models\Book;

class AuthorImage extends Model
{
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
