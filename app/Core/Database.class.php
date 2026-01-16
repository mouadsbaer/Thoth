<?php


namespace App\Core;

    class Database{
        private static $instance = null;
        private $pdo;
        private $stmt;

        private function __construct(){
            $configFile = __DIR__ . '/../../configs/config.php';
            if(!file_exists($configFile)){
                die ('Configuration error :'. $configFile);
            }
            $config = require $configFile;
            $requiredKeys = ['user', 'host', 'dbname', 'charset', 'pass'];
            foreach($requiredKeys as $key){
                if(!isset($config[$key])){
                    die("Missing configuration key : ". $key);
                }
            }
            $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            try{
                    $this->pdo = new PDO($dsn, $config['user'], $config['pass'], $options);
                }
                catch(PDOException $e){
                    die("Error !". $e->getMessage());
                }
        }

        // retourner l'instance de classe database:
        public static function getInstance(){
            if(is_null(self::$instance)){
                self::$instance = new self();
            }
            return self::$instance;
        }
        public function getConnection(){
            return $this->pdo;
        }

        // détruire la classe 
        public function __destruct(){
            if(!is_null($this->stmt)){
                $this->stmt = null;
            }
            if(is_null(this->pdo)){
                $this->pdo = null;
            }
        }
        
        // utilisation :
        // $database = Database::getInstance();
        // $pdo = $database->getConnection();
        // $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id AND active = :active");
        // $stmt->execute([
        //     ':id' => 1,
        //     ':active' => true
        // ]);

    }

?>