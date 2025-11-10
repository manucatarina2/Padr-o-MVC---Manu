<?php ob_start(); ?>
<div class="form-container">
    <form action="index.php?action=create" method="POST" class="product-form">
        <div class="form-group">
            <label for="name">Nome do Produto:</label>
            <input type="text" id="name" name="name" required class="form-input">
        </div>
        
        <div class="form-group">
            <label for="price">Preço (R$):</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required class="form-input">
        </div>
        
        <div class="form-group">
            <label for="category">Categoria:</label>
            <input type="text" id="category" name="category" required class="form-input">
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v4z"/>
                </svg>
                Salvar Produto
            </button>
            <a href="index.php" class="btn btn-cancel">
                <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                </svg>
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); ?>
<?php include 'views/layout.php'; ?>