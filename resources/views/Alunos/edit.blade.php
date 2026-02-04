<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-3">

    <h2>Editar Aluno</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $erro)
                <div>{{ $erro }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('alunos.update', $aluno->id) }}">
        @csrf
        @method('PUT')

        <label>Nome</label>
        <input type="text" name="nome" class="form-control mb-2" value="{{ $aluno->nome }}">

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-2" value="{{ $aluno->email }}">

        <label>Data de Nascimento</label>
        <input type="date" name="data_nascimento" class="form-control mb-2" value="{{ $aluno->data_nascimento }}">

        <button class="btn btn-success">Atualizar</button>
        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">Voltar</a>
    </form>

</body>
</html>