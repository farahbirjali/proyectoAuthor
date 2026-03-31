<?php
namespace Src\Post\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

class PostModel extends Model
{
    protected $table     = 'posts';
    protected $fillable  = ['id', 'subject', 'description',
                            'publish_date', 'status',
                            'author_id', 'num_of_comments'];
    public $incrementing = false;
    protected $keyType   = 'string';
}
