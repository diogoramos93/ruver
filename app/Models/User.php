<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',        
        'passaporte',   
        'role',
        'organizer_id', // (Se quiser pode deixar aqui por enquanto, mesmo sem usar)
        'foto',        
        'usuario',
        'telefone',
        'endereco',
        'pais',
        'cidade',
        'estado',
        'cep',
        'data_nascimento',
        'sexo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'data_nascimento' => 'date',
        ];
    }

    // 👇 CORRIGIDO: Um usuário TEM UM organizador (vinculado pelo user_id lá na tabela organizers)
    public function organizer()
    {
        return $this->hasOne(Organizer::class, 'user_id');
    }
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function favoritos()
    {
        // Um usuário pode favoritar vários eventos através da tabela 'favorites'
        return $this->belongsToMany(Event::class, 'favorites', 'user_id', 'event_id')->withTimestamps();
    }

    /**
     * Remove caracteres não numéricos de um CPF.
     */
    public static function normalizeCpf(?string $cpf): string
    {
        return preg_replace('/\D/', '', (string) $cpf);
    }

    /**
     * Formata 11 dígitos numéricos como CPF padrão (000.000.000-00).
     */
    public static function formatCpf(string $cpfDigits): string
    {
        if (strlen($cpfDigits) !== 11) {
            return $cpfDigits;
        }

        return substr($cpfDigits, 0, 3) . '.'
            . substr($cpfDigits, 3, 3) . '.'
            . substr($cpfDigits, 6, 3) . '-'
            . substr($cpfDigits, 9, 2);
    }

    /**
     * Normaliza telefone brasileiro removendo máscara, DDI +55 e zero inicial do DDD.
     */
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        if (str_starts_with($digits, '55') && strlen($digits) >= 12 && strlen($digits) <= 13) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0') && (strlen($digits) === 11 || strlen($digits) === 12)) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }

}