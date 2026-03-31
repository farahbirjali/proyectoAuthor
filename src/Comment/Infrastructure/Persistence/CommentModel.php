<?php
namespace Src\Comment\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

class CommentModel extends Model
{
    protected $table = 'comments';

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'id',
        'description',
        'author_id',
        'post_id',
        'comment_date',
        'status'
    ];

    public $incrementing = false; // porque usamos UUID
    protected $keyType = 'string'; // la clave primaria es string
}