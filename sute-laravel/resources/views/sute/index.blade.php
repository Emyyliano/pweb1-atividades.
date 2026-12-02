<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUTE - Sistema Único de Transportes Escolares</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { margin: 0; background: #f4f6f9; color: #333; }
        header { background: #1e3a8a; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 1.3rem; }
        header a { background: #facc15; color: #1e293b; text-decoration: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; font-size: 0.9rem; }
        .container { max-width: 1150px; margin: 24px auto; padding: 0 16px; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; }
        .alert-sucesso { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-erro { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-erro ul { margin: 6px 0 0 18px; padding: 0; }
        .grid-forms { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; margin-bottom: 28px; }
        .card { background: #fff; padding: 18px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .card h2, .card h3 { margin-top: 0; color: #1e3a8a; }
        label { display: block; font-size: 0.88rem; font-weight: 600; margin-top: 10px; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 9px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 5px; }
        .checkbox-row { display: flex; align-items: center; gap: 8px; margin-top: 10px; }
        .checkbox-row label { margin: 0; }
        button { margin-top: 14px; background: #2563eb; color: #fff; border: none; padding: 9px 14px; border-radius: 5px; cursor: pointer; font-weight: 600; }
        button:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; margin-top: 0; padding: 6px 10px; font-size: 0.82rem; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { margin-top: 0; padding: 6px 10px; font-size: 0.82rem; }
        .rota-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 12px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 0.78rem; font-weight: bold; background: #e0e7ff; color: #1e40af; }
        .badge-acessivel { background: #dcfce7; color: #166534; }
        .lista { list-style: none; padding: 0; margin: 10px 0 0 0; }
        .lista li { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 8px; background: #f8fafc; }
        .inline-form { display: flex; align-items: center; gap: 6px; }
        .inline-form select { width: auto; margin-top: 0; padding: 5px 8px; }
        .custo { color: #b91c1c; font-weight: bold; }
    </style>
</head>
<body>

<header>
    <h1>SUTE — Transporte Escolar (Laravel)</h1>
    <a href="{{ route('sute.json') }}" target="_blank">Exportar JSON</a>
</header>

<div class="container">

    {{-- Mensagem de Sucesso --}}
    @if (session('sucesso'))
        <div class="alert alert-sucesso">
            {{ session('sucesso') }}
        </div>
    @endif

    {{-- Mensagens de Erro de Validação --}}
    @if ($errors->any())
        <div class="alert alert-erro">
            <strong>Ops! Corrija os erros abaixo:</strong>
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORMULÁRIOS DE CADASTRO --}}
    <div class="grid-forms">

        {{-- 1. Cadastrar Rota --}}
        <div class="card">
            <h3>Nova Rota</h3>
            <form method="POST" action="{{ route('rotas.store') }}">
                @csrf
                <label>Nome da Rota:</label>
                <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Ex: Zona Rural - Centro" required>

                <label>Distância (km):</label>
                <input type="number" step="0.1" name="distancia_km" value="{{ old('distancia_km') }}" placeholder="Ex: 12.5" required>

                <button type="submit">Cadastrar Rota</button>
            </form>
        </div>

        {{-- 2. Cadastrar Veículo --}}
        <div class="card">
            <h3>Novo Veículo</h3>
            <form method="POST" action="{{ route('veiculos.store') }}">
                @csrf
                <label>Tipo de Veículo:</label>
                <select name="tipo" id="tipoVeiculo" onchange="alterarCamposVeiculo()">
                    <option value="Van" {{ old('tipo') === 'Van' ? 'selected' : '' }}>Van Escolar</option>
                    <option value="Onibus" {{ old('tipo') === 'Onibus' ? 'selected' : '' }}>Ônibus Escolar</option>
                </select>

                <label>Placa (Padrão DETRAN):</label>
                <input type="text" name="placa" value="{{ old('placa') }}" placeholder="ABC-1234 ou ABC1D23" required>

                <label>Capacidade (1 a 100 lugares):</label>
                <input type="number" name="capacidade" value="{{ old('capacidade') }}" min="1" max="100" required>

                <div id="campoOnibus" style="display: none;">
                    <label>Número de Eixos (2 a 6):</label>
                    <input type="number" name="numero_eixos" value="{{ old('numero_eixos', 2) }}" min="2" max="6">
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="acessivel" name="acessivel" value="1" {{ old('acessivel') ? 'checked' : '' }}>
                    <label for="acessivel">Possui acessibilidade (PCD)</label>
                </div>

                <button type="submit">Cadastrar Veículo</button>
            </form>
        </div>

        {{-- 3. Cadastrar Aluno --}}
        <div class="card">
            <h3>Novo Aluno</h3>
            <form method="POST" action="{{ route('alunos.store') }}">
                @csrf
                <label>Nome do Aluno:</label>
                <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Sem números" required>

                <label>Matrícula (apenas números):</label>
                <input type="text" name="matricula" value="{{ old('matricula') }}" placeholder="Ex: 2026001" required>

                <label>Rota:</label>
                <select name="rota_id" required>
                    <option value="">Selecione uma rota...</option>
                    @foreach ($rotas as $rota)
                        <option value="{{ $rota->id }}" {{ old('rota_id') == $rota->id ? 'selected' : '' }}>
                            {{ $rota->nome }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Cadastrar Aluno</button>
            </form>
        </div>

    </div>

    {{-- PAINEL DE ROTAS E ALUNOS --}}
    <div class="card">
        <h2>Rotas Ativas ({{ $rotas->count() }})</h2>

        @forelse ($rotas as $rota)
            <div style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 16px;">
                <div class="rota-header">
                    <div>
                        <strong>{{ $rota->nome }}</strong>
                        <span class="badge">{{ $rota->distancia_km }} km</span>
                        <span class="badge">{{ $rota->alunos->count() }} alunos</span>
                        <span class="custo" style="margin-left: 8px;">
                            Custo Prefeitura: R$ {{ number_format($rota->calcularCustoMensalPrefeitura(), 2, ',', '.') }}/mês
                        </span>
                    </div>

                    <div class="inline-form">
                        {{-- Vincular/Trocar Veículo --}}
                        <form method="POST" action="{{ route('rotas.vincular', $rota) }}" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <select name="veiculo_id">
                                <option value="">Sem veículo</option>
                                @foreach ($veiculos as $veiculo)
                                    <option value="{{ $veiculo->id }}" {{ $rota->veiculo_id == $veiculo->id ? 'selected' : '' }}>
                                        {{ $veiculo->tipo }} - {{ $veiculo->placa }} ({{ $veiculo->capacidade }} lug.)
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-sm">Vincular</button>
                        </form>

                        {{-- Excluir Rota --}}
                        <form method="POST" action="{{ route('rotas.destroy', $rota) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Excluir esta rota e seus alunos?')">Excluir</button>
                        </form>
                    </div>
                </div>

                <p style="margin: 0 0 8px 0; font-size: 0.9rem;">
                    <strong>Veículo alocado:</strong>
                    @if ($rota->veiculo)
                        {{ $rota->veiculo->tipo }} ({{ $rota->veiculo->placa }}) — {{ $rota->veiculo->capacidade }} lugares
                    @else
                        <em>Nenhum veículo vinculado</em>
                    @endif
                </p>

                {{-- Lista de Alunos da Rota --}}
                <ul class="lista">
                    @forelse ($rota->alunos as $aluno)
                        <li>
                            <div>
                                <strong>{{ $aluno->nome }}</strong> — Matrícula: {{ $aluno->matricula }}
                            </div>
                            <div class="inline-form">
                                {{-- Mover Aluno de Rota --}}
                                @if ($rotas->count() > 1)
                                    <form method="POST" action="{{ route('alunos.mover', $aluno) }}" class="inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="rota_id">
                                            @foreach ($rotas as $outraRota)
                                                <option value="{{ $outraRota->id }}" {{ $aluno->rota_id == $outraRota->id ? 'selected' : '' }}>
                                                    {{ $outraRota->nome }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn-sm">Mover</button>
                                    </form>
                                @endif

                                {{-- Excluir Aluno --}}
                                <form method="POST" action="{{ route('alunos.destroy', $aluno) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Remover</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li style="color: #64748b;">Nenhum aluno nesta rota.</li>
                    @endforelse
                </ul>
            </div>
        @empty
            <p>Nenhuma rota cadastrada ainda. Crie uma rota acima para começar.</p>
        @endforelse
    </div>

    {{-- FROTA DE VEÍCULOS --}}
    <div class="card">
        <h2>Frota Cadastrada ({{ $veiculos->count() }})</h2>
        <ul class="lista">
            @forelse ($veiculos as $veiculo)
                <li>
                    <div>
                        <strong>{{ $veiculo->tipo }} — {{ $veiculo->placa }}</strong>
                        <span class="badge">{{ $veiculo->capacidade }} lugares</span>
                        @if ($veiculo->tipo === 'Onibus')
                            <span class="badge">{{ $veiculo->numero_eixos }} eixos</span>
                        @endif
                        @if ($veiculo->acessivel)
                            <span class="badge badge-acessivel">Acessível</span>
                        @endif
                        <span class="custo" style="margin-left: 8px;">
                            Manutenção (100km): R$ {{ number_format($veiculo->calcularCustoManutencao(100.0), 2, ',', '.') }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('veiculos.destroy', $veiculo) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Excluir</button>
                    </form>
                </li>
            @empty
                <li style="color: #64748b;">Nenhum veículo cadastrado na frota.</li>
            @endforelse
        </ul>
    </div>

</div>

<script>
    function alterarCamposVeiculo() {
        const tipo = document.getElementById('tipoVeiculo').value;
        document.getElementById('campoOnibus').style.display = (tipo === 'Onibus') ? 'block' : 'none';
    }
    alterarCamposVeiculo();
</script>

</body>
</html>