
<?php 


class Database {

    private String $host;
    private String $dbname;
    private String $user;
    private String $pass;

    public  function __construct(){
        $this->host = "localhost";
        $this->dbname = "new_forum";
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

}


?>