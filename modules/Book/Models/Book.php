<?php

namespace Modules\Book\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'name',
        'id_tags',
        'id_author',
        'id_user',
        'pages',
        'percentageRead'
    ];

}
