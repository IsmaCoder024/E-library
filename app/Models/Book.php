<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    use HasFactory;
    protected $fillable = [
        'title',
        'author_id',
        'genre_id',
        'subject_id',
    ];

    public function author(){
        return $this->belongsTo(Author::class);
    }
    public function genre(){
        return $this->belongsTo(Genre::class);
    }
    public function subject(){
        return $this->belongsTo(Subject::class);
    }
}
