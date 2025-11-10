<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gerenciamento de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo-container">
                <img src="logo.png" alt="Logo do Sistema" class="logo" onerror="this.style.display='none'">
            </div>
            <h1>Sistema de Produtos</h1>
            <nav class="nav">
                <a href="index.php" class="nav-link">
                    <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/>
                    </svg>
                    Listar Produtos
                </a>
                <a href="index.php?action=create" class="nav-link">
                    <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                    </svg>
                    Adicionar Produto
                </a>
            </nav>
        </header>
        
        <main class="main-content">
            <?php echo $content; ?>
        </main>
        
        <footer class="footer">
            <p>&copy; 2025 Sistema de Gerenciamento - Todos os direitos reservados</p>
        </footer>
    </div>
</body>
</html>