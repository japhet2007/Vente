<?php
require_once 'Database.php';
    class Produit{
        private $table;
        private $id;
        private $bd;

        public function __construct(){
            $this->bd=new Database();
            $this->table="product";
            $this->id="id";
        }

        public function createUpdate($nom, $prix, $quantite, $alerte, $cat, $fab, $exp, $id=null){
            //Ajout
            if($id==null){
                $sql="INSERT INTO ".$this->table." SET nom=:n,  prix_unitaire=:p, quantite_stock=:q, date_fabrication=:fab, date_expiration=:exp, stock_alerte=:alerte, category_id=:cat";
                $params=[
                    ':n'=>$nom,
                    ':p'=>$prix,
                    ':q'=>$quantite,
                    ':alerte'=>$alerte,
                    ':cat'=>$cat,
                    ':fab'=>$fab,
                    ':exp'=>$exp

                ];
                $res=$this->bd->insertion($sql, $params);
                return $res;
            }else{
                $sql="UPDATE ".$this->table." SET nom=:n, prix_unitaire=:p, quantite_stock=:q, stock_alerte=:alerte, category_id=:cat WHERE id=:id";
                $params=[
                    ':n'=>$nom,
                    ':p'=>$prix,
                    ':q'=>$quantite,
                    ':alerte'=>$alerte,
                    ':cat'=>$cat,
                    ':id'=>$id,
                    ':fab'=>$fab,
                    ':exp'=>$exp
                ];
                $res=$this->bd->query($sql, $params);
                return $res;
            }
        }

        public function find($id=null){
            if($id==null){
                $sql="SELECT product.*, category.nom AS categorieNom FROM ".$this->table." INNER JOIN category ON category.id=product.category_id ORDER BY id DESC";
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
        public function findByCategory($catId){
            $sql="SELECT * FROM ".$this->table." WHERE category_id=:catId";
            $params=[':catId'=>$catId];
            $req=$this->bd->query($sql, $params);
            $res=$this->bd->recover($req, false);
            return $res;
        }
          public function findByName($name){
            $sql="SELECT * FROM ".$this->table." WHERE nom LIKE :name";
            $params=[':name'=>'%'.$name.'%'];
            $req=$this->bd->query($sql, $params);
            $res=$this->bd->recover($req, false);
            return $res;
        }

        public function saveProductImage($id, $imagePath){
            $sql="UPDATE ".$this->table." SET image=:image WHERE id=:id";
            $params=[
                ':image'=>$imagePath,
                ':id'=>$id
            ];
            $res=$this->bd->query($sql, $params);
            return $res;
        }
        public function ProductsWithLowStock($threshold){
            $sql="SELECT * FROM ".$this->table." WHERE quantite_stock < :threshold";
            $params=[':threshold'=>$threshold];
            $req=$this->bd->query($sql, $params);
            $res=$this->bd->recover($req, false);
            return $res;
        }
        
        public function countProducts(){
            $sql="SELECT COUNT(*) as total FROM ".$this->table;
            $req=$this->bd->query($sql);
            $res=$this->bd->recover($req);
            return $res;
        }
        public function countProductsWithLowStock(){
            $sql="SELECT COUNT(*) as total FROM ".$this->table." WHERE quantite_stock <15 LIMIT 3";
            $req=$this->bd->query($sql);
            $res=$this->bd->recover($req);
            return $res;
        }
        
    }
//     $prod1= new Produit();
//     echo "<pre>";
//   echo($prod1->createUpdate('Produit Test', 100, 50, 10, 1, '2023-01-01', '2024-01-01'));  
//     echo "</  pre>";
?>