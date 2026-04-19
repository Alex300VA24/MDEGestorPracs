<?php
namespace App\Config;

use PDO;
use PDOException;
class Database {
    private static $instance = null;
    private $connection;
    
    private $host;
    private $database;
    private $username;
    private $password;
    private $port;
    
    private function __construct() {
        $this->loadConfig();
        $this->connect();
    }

    private function loadConfig(): void
    {
        \App\Core\EnvLoader::load(__DIR__ . '/../../.env');

        $this->host     = \App\Core\EnvLoader::get('DB_HOST');
        $this->database = \App\Core\EnvLoader::get('DB_NAME');
        $this->username = \App\Core\EnvLoader::get('DB_USER');
        $this->password = \App\Core\EnvLoader::get('DB_PASS');
        $this->port     = \App\Core\EnvLoader::get('DB_PORT', '1433');
    }
    
    private function connect() {
        try {
            $dsn = "sqlsrv:Server={$this->host},{$this->port};Database={$this->database}";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                //PDO::ATTR_EMULATE_PREPARES => false, // Habilitar consultas preparadas nativas
            ];
            
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $e) {
            throw new \RuntimeException('Error de conexión a la base de datos');
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
}
