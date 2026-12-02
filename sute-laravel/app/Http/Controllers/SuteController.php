<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Rota;
use App\Models\Veiculo;
use Illuminate\Http\Request;

class SuteController extends Controller
{
    // Painel Principal (Rotas, Alunos e Custos)
    public function index()
    {
        $rotas = Rota::with(['alunos', 'veiculo'])->get();
        $veiculos = Veiculo::all();

        return view('sute.index', compact('rotas', 'veiculos'));
    }

    // --- ROTAS ---
    public function storeRota(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'distancia_km' => ['required', 'numeric', 'gt:0'],
        ], [
            'distancia_km.gt' => 'A distância da rota deve ser maior que zero.',
        ]);

        Rota::create($dados);

        return redirect()->route('sute.index')->with('sucesso', 'Rota cadastrada com sucesso!');
    }

    public function destroyRota(Rota $rota)
    {
        $rota->delete();
        return redirect()->route('sute.index')->with('sucesso', 'Rota removida com sucesso!');
    }

    public function vincularVeiculo(Request $request, Rota $rota)
    {
        $dados = $request->validate([
            'veiculo_id' => ['nullable', 'exists:veiculos,id'],
        ]);

        $rota->update(['veiculo_id' => $dados['veiculo_id']]);

        return redirect()->route('sute.index')->with('sucesso', 'Veículo atualizado na rota!');
    }

    // --- VEÍCULOS ---
    public function storeVeiculo(Request $request)
    {
        $dados = $request->validate([
            'tipo' => ['required', 'in:Van,Onibus'],
            'placa' => ['required', 'string', 'unique:veiculos,placa', 'regex:/^[A-Z]{3}-?[0-9][A-Z0-9][0-9]{2}$/i'],
            'capacidade' => ['required', 'integer', 'min:1', 'max:100'],
            'acessivel' => ['nullable', 'boolean'],
            'numero_eixos' => ['nullable', 'required_if:tipo,Onibus', 'integer', 'min:2', 'max:6'],
        ], [
            'placa.regex' => 'A placa deve seguir o formato DETRAN (Ex: ABC-1234 ou ABC1D23).',
            'placa.unique' => 'Já existe um veículo cadastrado com esta placa.',
            'capacidade.max' => 'A capacidade máxima permitida é de 100 lugares.',
        ]);

        $dados['placa'] = strtoupper($dados['placa']);
        $dados['acessivel'] = $request->boolean('acessivel');

        if ($dados['tipo'] === 'Van') {
            $dados['numero_eixos'] = null;
        }

        Veiculo::create($dados);

        return redirect()->route('sute.index')->with('sucesso', 'Veículo cadastrado com sucesso!');
    }

    public function destroyVeiculo(Veiculo $veiculo)
    {
        $veiculo->delete();
        return redirect()->route('sute.index')->with('sucesso', 'Veículo excluído da frota!');
    }

    // --- ALUNOS ---
    public function storeAluno(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:80', 'regex:/^[^\d]+$/'],
            'matricula' => ['required', 'string', 'max:20', 'unique:alunos,matricula', 'regex:/^[0-9]+$/'],
            'rota_id' => ['required', 'exists:rotas,id'],
        ], [
            'nome.min' => 'O nome do aluno deve ter pelo menos 3 caracteres.',
            'nome.regex' => 'O nome do aluno não pode conter números.',
            'matricula.regex' => 'A matrícula deve conter apenas números.',
            'matricula.unique' => 'Esta matrícula já está cadastrada.',
        ]);

        Aluno::create($dados);

        return redirect()->route('sute.index')->with('sucesso', 'Aluno cadastrado com sucesso!');
    }

    public function moverAluno(Request $request, Aluno $aluno)
    {
        $dados = $request->validate([
            'rota_id' => ['required', 'exists:rotas,id'],
        ]);

        $aluno->update(['rota_id' => $dados['rota_id']]);

        return redirect()->route('sute.index')->with('sucesso', 'Aluno movido para a nova rota!');
    }

    public function destroyAluno(Aluno $aluno)
    {
        $aluno->delete();
        return redirect()->route('sute.index')->with('sucesso', 'Aluno removido com sucesso!');
    }

    // --- EXPORTAÇÃO JSON ---
    public function exportarJson()
    {
        $rotas = Rota::with(['alunos', 'veiculo'])->get();
        $frota = Veiculo::all();

        return response()->json([
            'rotas' => $rotas,
            'frota' => $frota,
        ]);
    }
}