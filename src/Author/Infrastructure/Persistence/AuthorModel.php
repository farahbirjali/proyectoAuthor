<?php
namespace Src\Author\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

class AuthorModel extends Model
{
    protected $table     = 'authors';
    protected $fillable  = ['id', 'first_name', 'last_name', 'date_of_birth'];
    public $incrementing = false;
    protected $keyType   = 'string';
}
