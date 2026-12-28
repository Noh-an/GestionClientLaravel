<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Client extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'telephone'];

    /**
     * Les événements du modèle (booted)
     */
    protected static function booted(): void
    {
        static::saving(function (Client $client) {
            // On vérifie si un autre client a déjà cet email
            $emailExiste = static::where('email', $client->email)
                // Vérifie si l'id n'appartient pas a un autre client
                ->where('id', '!=', $client->id) // ignore le client actuel en cas de mise à jour
                ->exists();

            if ($emailExiste) {
                // Déclenche une erreur de validation Laravel (erreur 422 propre)
                throw ValidationException::withMessages([
                    'email' => 'Cet email est déjà utilisé.',
                ]);
            }
        });
    }
}