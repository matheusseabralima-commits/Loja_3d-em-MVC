<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- O caminho para o CSS (volta uma pasta e entra na pasta css) -->
    <link rel="stylesheet" href="../css/index.css"> 
    
    <title>e object | Loja 3D</title>
    <!-- Use o seu logo `e object` como favicon se quiser -->
    <link rel="shortcut icon" href="../img/logo.jpg" type="image/x-icon">
</head>

<body>

    <header>
        <nav class="cabecalho">
            <!-- A logo agora aponta para a raiz do site -->
            <a class="logo" href="/">
                <img src="../img/logo.jpg" alt="Logo e object">
            </a>

            <!-- Nova Barra de Pesquisa -->
            <form class="search-bar" method="GET" action="/search">
                <select name="category" class="search-options">
                    <option value="all">Todas as Categorias</option>
                    <option value="personagens">Personagens</option>
                    <option value="veiculos">Veículos</option>
                    <option value="armas">Armas</option>
                    <option value="decoracao">Decoração</option>
                </select>
                <input type="text" name="term" class="search-input" placeholder="Buscar produtos...">
                <button type="submit" class="search-button">
                    <!-- Ícone de Lupa (SVG) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.099zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </button>
            </form>

            <div class="cabecalho__icones">
                <a href="/novo-produto">Novo Produto</a>
                <a href="/login">Login</a>
            </div>
        </nav>
    </header>