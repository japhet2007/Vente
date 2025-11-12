<?php
    class Database{
        private $dsn;
        private $username;
        private $password;
        private $pdo;
        
        public function __construct(){
            $this->dsn="mysql:host=localhost; dbname=sales_management; charset=utf8";
            $this->username="root";
            $this->password="";
        }
        
        public function connect(){
            try{
                $this->pdo=new PDO($this->dsn, $this->username, $this->password);
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
               return $this->pdo;
            }
            catch(PDOException $e){
                return false;
            }
             
        }

        public function insertion($sql, $params=null){
            $id=null;
            $pdo=$this->connect();

            $req=$pdo->prepare($sql);

            if($params==null){
                $req->execute();
            }else{
                $req->execute($params);
            }

            $id=$pdo->lastInsertId();

            return $id;
        }

        public function query($sql, $params=null){

            $pdo=$this->connect();

            $req=$pdo->prepare($sql);

            if($params==null){
                $req->execute();
            }else{
                $req->execute($params);
            }
            return $req;
        }

        public function recover($req, $one=true){

            $req->SetFetchMode(PDO::FETCH_OBJ);
            
            if($one == true){
                $res=$req->fetch();
            }else{
                $res=$req->fetchAll();
            }

            return $res;
        }
    }

?>