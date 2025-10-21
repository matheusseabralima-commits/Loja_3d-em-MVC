<?php require_once 'inicio-html.php'; ?>

<!-- Container de produtos -->
<ul class="produtos__container">
    <?php foreach ($productList as $produto): ?>
        <li class="produtos__item">
            <!-- Caminho da imagem ajustado para a raiz -->
            <img src="/<?= htmlspecialchars($produto['imagem_url']); ?>" alt="<?= htmlspecialchars($produto['nome']); ?>">
            
            <div class="descricao-produto">
                <h3><?= htmlspecialchars($produto['nome']); ?></h3>
                <p class="produto__preco">R$ <?= htmlspecialchars(number_format($produto['preco'], 2, ',', '.')); ?></p>
                
                <a href="#" class="btn-comprar">Adicionar ao Carrinho</a>
                
                <div class="acoes-produto">
                    <span></span>
                    <div class="links-edicao">
                        <!-- Links precisam ser ajustados para o novo padrão de rotas -->
                        <a href="/editar-produto?id=<?= $produto['id']; ?>">Editar</a>
                        <a href="/remover-produto?id=<?= $produto['id']; ?>">Excluir</a>
                    </div>
                </div>
            </div>
        </li>
    <?php endforeach; ?>
</ul>

<?php require_once 'fim-html.php'; ?>
