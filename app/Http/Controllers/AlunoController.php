<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Models\Aluno;

class AlunoController extends Controller
{
    public function index()
    {
        $aluno = Aluno::orderByDesc('id')->get();
        return view ('aluno.index', compact('aluno'));
    }

    public function create()
    {
        return view('aluno.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'min:3'],
            'email'=> ['required', 'email', 'unique:aluno'],  
            'data_nascimento' => ['required', 'date']
        ]);

        Aluno::create([
            'nome' => $validated['nome'],
            'email'=> $validated['email'],
            'data_nascimento'=> $validated['data_nascimento']
        ]);
        
        return redirect()->route('aluno.index');
    }

    public function edit(string $id)
    {
        $validated = $request->validated([
            'nome' => ['required', 'string', 'min:3'],
            'email'=> ['required', 'email', 'unique:aluno'],  
            'data_nascimento' => ['required', 'date']
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
