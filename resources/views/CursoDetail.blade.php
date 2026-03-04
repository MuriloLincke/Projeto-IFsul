<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detalhe do Curso</title>
</head>
<body>
    @include('header')

    <br>
    <div class="container">
        <h2>Detalhe do Curso</h2>
        <p><b>ID:</b> {{ $curso['id'] }}</p>
        <p><b>Titulo:</b> {{ $curso['titulo'] }}</p>
        <p><b>Preco:</b> R$ {{ $curso['preco'] }}</p>
        <br>
        <a href="/cursos" class="btn btn-secondary">Voltar</a>
    </div>
</body>
</html>
