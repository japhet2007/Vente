<?php
    require_once 'Database.php';
    class LigneVente{
        private $table;
        private $id;
        private $bd;

        public function __construct(){
            $this->bd=new Database();
            $this->table="sale_line";
            $this->id="id";
        }

        public function createUpdate($vente_id, $produit_id, $quantite, $sous_total,  $id=null){
            //Ajout
            if($id==null){
                $sql="INSERT INTO ".$this->table." SET sale_id=:vente, product_id=:produit, soustotal=:stotal, quantite=:qte";
                $params=[
                    ':vente'=>$vente_id,
                    ':produit'=>$produit_id,
                    ':qte'=>$quantite,
                    ':stotal'=>$sous_total
                ];
                $res=$this->bd->insertion($sql, $params);
                return $res;
            }else{
                $sql="UPDATE ".$this->table." SET vente_id=:vente, produit_id=:produit, quantite=:qte, WHERE id=:id";
                $params=[
                    ':vente'=>$vente_id,
                    ':produit'=>$produit_id,
                    ':qte'=>$quantite,
                    ':id'=>$id,
                    ':stotal'=>$sous_total
                ];
                $res=$this->bd->query($sql, $params);
                return $res;
            }
        }

        public function find($id=null){
            if($id==null){
                $sql="SELECT * FROM ".$this->table . " JOIN produit ON sale_line.produit_id=product.id";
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