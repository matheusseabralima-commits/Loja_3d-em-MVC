<?php require_once 'inicio-html.php'; ?>

<!-- Estrutura de produtos -->
<ul class="produtos__container">
    <?php foreach ($productList as $produto): ?>
        <li class="produtos__item">
            <!-- Agora usamos a sintaxe de objeto -> -->
            <img src="../<?= htmlspecialchars($produto->imagem_url); ?>" alt="<?= htmlspecialchars($produto->nome); ?>">
            
            <div class="descricao-produto">
                <h3><?= htmlspecialchars($produto->nome); ?></h3>
                
                <!-- Usamos a função do Modelo para formatar o preço -->
                <p class="produto__preco"><?= htmlspecialchars($produto->getPrecoFormatado()); ?></p>
                
                <a href="#" class="btn-comprar">Adicionar ao Carrinho</a>
                
                <div class="acoes-produto">
                    <span></span>
                    <div class="links-edicao">
                        <a href="editar-produto.php?id=<?= $produto->id; ?>">Editar</a>
                        <a href="remover-produto.php?id=<?= $produto->id; ?>">Excluir</a>
                    </div>
                </div>
            </li>
    <?php endforeach; ?>
</ul>

<?php require_once 'fim-html.php'; ?>