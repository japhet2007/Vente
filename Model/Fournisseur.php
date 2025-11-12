<?php
    require_once "Database.php";
    class Fournisseur{
        private $table;
        private $id;
        private $bd;

        public function __construct(){
            $this->bd=new Database();
            $this->table="supplier";
            $this->id="id";
        }

        public function createUpdate($nom, $prenom, $email, $telephone, $id=null){
            //Ajout
            if($id==null){
                $sql="INSERT INTO ".$this->table." SET nom=:n, prenom=:prn, email=:mail, telephone=:tel";
                $params=[
                    ':n'=>$nom,
                    ':mail'=>$email,
                    ':tel'=>$telephone,
                    ':prn'=>$prenom
                ];
                $res=$this->bd->insertion($sql, $params);
                return $res;
            }else{
                $sql="UPDATE ".$this->table." SET nom=:n, email=:mail, telephone=:tel WHERE id=:id";
                $params=[
                    ':n'=>$nom,
                    ':mail'=>$email,
                    ':tel'=>$telephone,
                    ':id'=>$id,
                    ':prn'=>$prenom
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

    }
?>