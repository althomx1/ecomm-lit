
<?php 


class Database {

    private String $host;
    private String $dbname;
    private String $user;
    private String $pass;

    public  function __construct(){
        $this->host = "localhost";
        $this->dbname = "new_new_db";
        $this->user = "root";
        $this->pass = "";
    }
    
    public function conn(){
       
        try { 
            $pdo = new PDO("mysql:host={$this->host};dbname={$this->dbname}",$this->user,$this->pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) { 
            echo "Connection is refused" . $e->getMessage();
        }

        return $pdo;
    }

    public function loadProducts(){
        $pdo = $this->conn();

        $sql = "select * from products";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $res; 

    }

}


?>