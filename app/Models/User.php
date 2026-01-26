<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;
    protected $table = 'usuario';
    public $timestamps = false; // Como não vi created_at no seu print, desative isso

    // Campos que podem ser editados
    protected $fillable = [
        'nome',
        'email',
        'endereco',
        'altura',
        'peso'
    ];
    public function atualizarPerfil(array $dados)
    {
        $this->fill($dados);
        return $this->save();
    }
}
