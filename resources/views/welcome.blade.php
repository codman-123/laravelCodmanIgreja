<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
    <form action="{{ route('sedes.update',[1])}}" method="POST">
        @csrf
        @method("PUT")
        <input type="text" name="nome" value="sede">
        <input type="tel" name="telefone" value="123123123">
        <input type="email" name="email" value="edv0272@gmail.com">
        <input type="text" name="data_fundacao" value="2025-02-19">
        <input type="text" name="tipo" value="sei lá 2">
        <input type="text" name="status" value="activa">
        <input type="number" name="capacidade_de_alunos" value="20">
        <input type="text" name="provincia_id" value="1">
        <button type="submit">Enviar</button>
    </form>

    <p>
        @if ($errors->any())
            @foreach ($errors->all() as $erro )
                <p>{{$erro}}</p>
            @endforeach
        @endif
    </p>


</body>
</html>