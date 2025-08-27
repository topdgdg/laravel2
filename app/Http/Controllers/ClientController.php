<?php

namespace App\Http\Controllers;

use App\Models\Clients;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    public function create() 
    {
        return view('clients.create');
    }

    public function store(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' =>'nullable|email',
            'cpf' => 'required|numeric',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')->with('sucess', 'Cliente cadastrado com sucesso');
    }
}
