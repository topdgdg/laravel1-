<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Produtos</title>
     <style>
        body {
        font-family: sans-serif;
        text-align: center;
        margin-top: 50px;
        }
        h1 {
            color: #125617;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            background: #668472;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Nossos Produtos</h1>
    <ul>
        @foreach ($produtos as $produto)
            <li>
                ID: {{ $produto->id }} <br>
                Nome: {{ $produto->name }} <br>
                Preço: {{ $produto->price }} 
            </li>
            @endforeach
    </ul>
</body>
</html>