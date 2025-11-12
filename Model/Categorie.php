<?php
    require_once 'Database.php';
    class Categorie{
        private $table;
        private $id;
        private $bd;

        public function __construct(){
            $this->bd=new Database();
            $this->table="category";
            $this->id="id";
        }

        public function createUpdate($name, $id=null){
            //add
            if($id==null){
                $sql="INSERT INTO ".$this->table." SET nom=:name";
                $params=[
                    ':name'=>$name
                ];
                $res=$this->bd->insertion($sql, $params);
                return $res;    
            }else{
                //update
                $sql="UPDATE ".$this->table." SET name=:name WHERE id=:id";
                $params=[
                    ':name'=>$name,
                    ':id'=>$id
                ];
                $res=$this->bd->query($sql, $params);
                return $res;
            }
        }

        public function find($id=null){
            if($id==null){
                $sql="SELECT * FROM ".$this->table." ORDER BY id DESC";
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