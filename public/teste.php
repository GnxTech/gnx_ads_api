<?php
/**
 * TESTE RÁPIDO DA API
 * Salve este arquivo como: C:\xampp\htdocs\gnx_ads_api\public\test.php
 * Acesse: http://localhost/gnx_ads_api/public/test.php
 */

echo "<h1>Teste de API - GNX Ads</h1>";
echo "<hr>";

// Teste 1: PHP funcionando
echo "<h2>✅ PHP está funcionando!</h2>";
echo "<p>Versão: " . phpversion() . "</p>";

// Teste 2: Verifica arquivos core
echo "<h2>Teste de Arquivos Core:</h2>";
$arquivos = [
    'Router.php' => __DIR__ . '/../app/core/Router.php',
    'Response.php' => __DIR__ . '/../app/core/Response.php',
    'JWT.php' => __DIR__ . '/../app/core/JWT.php',
    'AuthMiddleware.php' => __DIR__ . '/../app/core/AuthMiddleware.php',
];

foreach ($arquivos as $nome => $caminho) {
    if (file_exists($caminho)) {
        $tamanho = filesize($caminho);
        if ($tamanho > 0) {
            echo "✅ $nome existe ($tamanho bytes)<br>";
        } else {
            echo "⚠️ $nome existe mas está vazio (0 bytes)<br>";
        }
    } else {
        echo "❌ $nome NÃO encontrado<br>";
    }
}

// Teste 3: Verifica controllers
echo "<h2>Teste de Controllers:</h2>";
$controllers = [
    'AuthController.php' => __DIR__ . '/../app/controllers/AuthController.php',
    'CampanhaController.php' => __DIR__ . '/../app/controllers/CampanhaController.php',
];

foreach ($controllers as $nome => $caminho) {
    echo file_exists($caminho) ? "✅ $nome existe<br>" : "❌ $nome NÃO encontrado<br>";
}

// Teste 4: Verifica rotas
echo "<h2>Teste de Rotas:</h2>";
$rotas = __DIR__ . '/../routes/api.php';
echo file_exists($rotas) ? "✅ api.php existe<br>" : "❌ api.php NÃO encontrado<br>";

// Teste 5: Teste de conexão com banco (se database.php existir)
echo "<h2>Teste de Banco de Dados:</h2>";
$dbConfig = __DIR__ . '/../app/config/database.php';
if (file_exists($dbConfig)) {
    echo "✅ database.php encontrado<br>";
    try {
        require_once $dbConfig;
        echo "✅ database.php carregado com sucesso<br>";
        
        // Tenta criar conexão
        if (function_exists('getConnection') || class_exists('Database')) {
            echo "✅ Classe/função de conexão disponível<br>";
        }
    } catch (Exception $e) {
        echo "❌ Erro ao carregar database.php: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ database.php NÃO encontrado<br>";
}

echo "<hr>";
echo "<h2>Próximos Passos:</h2>";
echo "<ol>";
echo "<li>Se todos os arquivos existem, substitua os arquivos vazios (0 bytes)</li>";
echo "<li>Configure o banco de dados em app/config/database.php</li>";
echo "<li>Teste a API: <a href='index.php'>index.php</a></li>";
echo "</ol>";