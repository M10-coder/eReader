<?php

namespace Modules\Book\Models;

use Illuminate\Database\Eloquent\Model;

class BookImage extends Model
{

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
