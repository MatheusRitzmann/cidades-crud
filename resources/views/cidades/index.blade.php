<!DOCTYPE html>
<html>
<head>
    <title>Cidades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h1>Cidades</h1>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('cidades.create') }}" class="btn btn-primary mb-3">Nova Cidade</a>

<table class="table table-bordered">
    <tr>
        <th>Nome</th>
        <th>Estado</th>
        <th>Ações</th>
    </tr>

    @foreach($cidades as $cidade)
    <tr>
        <td>{{ $cidade->nome }}</td>
        <td>{{ $cidade->estado->nome }}</td>
        <td>
            <a href="{{ route('cidades.edit', $cidade) }}" class="btn btn-warning btn-sm">Editar</a>

            <form action="{{ route('cidades.destroy', $cidade) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Excluir</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>