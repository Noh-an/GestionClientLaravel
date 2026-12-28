<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function index() {
        return Client::all(); //afficher toutes les lignes de la table clients
    }

    // Affiche un client de la table (Read)
    public function show($id) { 
        return Client::findOrFail($id); 
    }

    // Création d'un client (Create)
    public function store(Request $request) {
        $data = $request->validate(['nom'=>'required', 'prenom'=>'required','email'=>'required|email|unique:clients','telephone'=>'nullable']);
        return Client::create($data);
    }
    
    // Modifie une ligne de la table clients (Update)
    public function update(Request $request, $id) {
        $client = Client::findOrFail($id);
        $client->update($request->all());
        return $client;
    }
    
    // Supprime une ligne de la table clients (Delete)
    public function destroy($id) {
        $client = Client::findOrFail($id);
        $client->delete();
        return response()->noContent();
    }

    public function validationTel(string $telephone): bool{
        $pattern = '/^(?:\+33|0)\s?(?:\d{1})(?:[\s.-]?\d{2}){4}$/';
        return(bool) preg_match($pattern, $telephone);
    }
}
