<?php
    require_once 'Database.php';
    class Client{
        private $table;
        private $id;
        private $bd;

        public function __construct(){
            $this->bd=new Database();
            $this->table="client";
            $this->id="id";
        }

        public function createUpdate($nom, $prenom, $email, $telephone, $sexe, $id=null){
            //Ajout
            if($id==null){
                $sql="INSERT INTO ".$this->table." SET nom=:n, sexe=:sexe, email=:mail, telephone=:tel, prenom=:prn";
                $params=[
                    ':n'=>$nom,
                    ':mail'=>$email,
                    ':tel'=>$telephone,
                    ':prn'=>$prenom,
                    ':sexe'=>$sexe
                ];
                $res=$this->bd->insertion($sql, $params);
                return $res;
            }else{
                $sql="UPDATE ".$this->table." SET SET nom=:n, sexe=:sexe, email=:mail, telephone=:tel, prenom=:prn WHERE id=:id";
                $params=[
                    ':n'=>$nom,
                    ':mail'=>$email,
                    ':tel'=>$telephone,
                    ':id'=>$id,
                    ':prn'=>$prenom,
                    ':sexe'=>$sexe
                ];
                $res=$this->bd->query($sql, $params);
                return $res;
            }
        }
        public function find($id=null){
            if($id==null){

                $sql="SELECT * FROM ".$this->table;
                $req=$this->bd->query($sql);
                $res=$this->bd->recover($req, false);
                return $res;

            }else{

                $sql="SELECT * FROM ".$this->table." WHERE id=:id";
                $params=[':id'=>$id];
                $req=$this->bd->query($sql, $params);
                $res=$this->bd->recover($req);
                return $res;

            }
        }
        public function delete($id){
            $sql="DELETE FROM ".$this->table." WHERE id=:id";
            $params=[':id'=>$id];
            $res=$this->bd->query($sql, $params);
            return $res;
        }
        public function findByName($name){
            $sql="SELECT * FROM ".$this->table." WHERE nom LIKE :name";
            $params=[':name'=>'%'.$name.'%'];
            $req=$this->bd->query($sql, $params);
            $res=$this->bd->recover($req, false);
            return $res;
        }
        public function countClients(){
            $sql="SELECT COUNT(*) as total FROM ".$this->table;
            $req=$this->bd->query($sql);
            $res=$this->bd->recover($req);
            return $res;
        }
        
    }
?>