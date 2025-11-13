<?php

class Database {
    private static $instance = null;
    private $conn;

    // Configurações padrão (XAMPP → Postgres Docker)
    private $host = "localhost";        // Host do Docker/Servidor (localhost para desenvolvimento local)
    private $port = "5433";             // Porta exposta
    private $db   = "gnx_ads";          // Nome do novo banco
    private $user = "gnx_ads_user";     // Usuário dedicado
    private $pass = "Gnx@2025_ads!";    // Senha (pode alterar)

    private function __construct() {

        // Caso existam variáveis de ambiente, elas sobrescrevem os defaults
        $host = getenv("DB_HOST") ?: $this->host;
        $port = getenv("DB_PORT") ?: $this->port;
        $db   = getenv("DB_NAME") ?: $this->db;
        $user = getenv("DB_USER") ?: $this->user;
        $pass = getenv("DB_PASS") ?: $this->pass;

        $dsn = "pgsql:host={$host};port={$port};dbname={$db}";

        try {
            $this->conn = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Erro ao conectar ao banco de dados: " . $e->getMessage());
        }
    }

    public static function getConnection() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}
