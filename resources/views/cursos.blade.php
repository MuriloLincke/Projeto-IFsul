<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cursos</title>
</head>
<body>
    @include('header')

    <br>
    <div class="container">
        <h2>Lista de Cursos</h2>
    
        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titulo</th>
                    <th>Preco</th>
                    <th>Acao</th>
                </tr>
            </thead>


            <tbody>
            @foreach ($cursos as $c)
                <tr>
                    <td>{{ $c['id'] }}</td>
                    <td>{{ $c['titulo'] }}</td>
                    <td>R$ {{ $c['preco'] }}</td>
                    <td><a href="/cursos/{{ $c['id'] }}" class="btn btn-sm btn-success">Ver</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>

        
    </div>
</body>
</html>
