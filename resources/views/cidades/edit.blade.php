<!DOCTYPE html>
<html>
<head>
    <title>Editar Cidade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4>Editar Cidade</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cidades.update', $cidade) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nome da Cidade</label>
                    <input 
                        type="text" 
                        name="nome" 
                        value="{{ $cidade->nome }}" 
                        class="form-control"
                        placeholder="Digite o nome da cidade"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado_id" class="form-select">
                        @foreach($estados as $estado)
                            <option 
                                value="{{ $estado->id }}"
                                {{ $estado->id == $cidade->estado_id ? 'selected' : '' }}
                            >
                                {{ $estado->nome }} ({{ $estado->uf }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('cidades.index') }}" class="btn btn-secondary">
                        Voltar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Atualizar
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>