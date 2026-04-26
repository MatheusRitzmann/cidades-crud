<?php

namespace App\Http\Controllers; // 👈 FALTAVA ISSO

use App\Models\Cidade;
use App\Models\Estado;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CidadeController extends Controller
{
    public function index()
    {
        $cidades = Cidade::with('estado')->get();
        return view('cidades.index', compact('cidades'));
    }

    public function create()
    {
        $estados = Estado::all();
        return view('cidades.create', compact('estados'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'estado_id' => 'required'
        ]);

        Cidade::create($request->all());

        return redirect()->route('cidades.index')
            ->with('success', 'Cidade criada com sucesso!');
    }

    public function edit(Cidade $cidade)
    {
        $estados = Estado::all();
        return view('cidades.edit', compact('cidade', 'estados'));
    }

    public function update(Request $request, Cidade $cidade)
    {
        $cidade->update($request->all());

        return redirect()->route('cidades.index')
            ->with('success', 'Cidade atualizada!');
    }

    public function destroy(Cidade $cidade)
    {
        $cidade->delete();

        return redirect()->route('cidades.index')
            ->with('success', 'Cidade excluída!');
    }
}