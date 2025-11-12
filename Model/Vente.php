<?php
require_once 'Database.php';
class Vente
{
    private $table;
    private $id;
    private $bd;

    public function __construct()
    {
        $this->bd = new Database();
        $this->table = "sale";
        $this->id = "id";
    }

    public function createUpdate($pers, $client = null, $total = 0, $statut = "LIVREE", $id = null)
    {
        //add
        if ($id == null) {
            $sql = "INSERT INTO " . $this->table . " SET total=:total, client_id=:client, personnel_id=:pers, statut=:statut";
            $params = [
                ':client' => $client,
                ':statut' => $statut,
                ':pers' => $pers,
                ':total' => $total

            ];
            $res = $this->bd->insertion($sql, $params);
            return $res;
            //update
        } else {
            $sql = "UPDATE " . $this->table . " SET client_id=:client, statut=:statut WHERE id=:id";
            $params = [
                ':client' => $client,
                ':statut' => $statut,
                ':id' => $id,
                ':pers' => $pers,
                ':total' => $total
            ];
            $res = $this->bd->query($sql, $params);
            return $res;
        }
    }

    public function find($id = null)
    {
        if ($id == null) {
            $sql = "SELECT DISTINCT  sale.*, client.nom AS nomclient FROM " . $this->table . " JOIN personnel ON sale.personnel_id=personnel.id JOIN client ON sale.client_id=client.id JOIN sale_line ON sale.id=sale_line.sale_id";
            $req = $this->bd->query($sql);
            $res = $this->bd->recover($req, false);
            return $res;
        } else {
            $sql = "SELECT * FROM " . $this->table . " WHERE id=:id";
            $params = [':id' => $id];
            $req = $this->bd->query($sql, $params);
            $res = $this->bd->recover($req);
            return $res;
        }
    }
    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id=:id";
        $params = [':id' => $id];
        $res = $this->bd->query($sql, $params);
        return $res;
    }
    public function findByLigne($id)
    {
        $sql = "SELECT sale.*, sale_line.product_id As produit, sale_line.quantite As quantite, sale_line.soustotal As soustotal, client.nom As client, client.email AS email, product.prix_unitaire As pu  FROM " . $this->table . " JOIN sale_line ON sale.id=sale_line.sale_id JOIN client ON sale.client_id=client.id JOIN product ON product.id=sale_line.product_id WHERE sale.id=:id";
        $params = [':id' => $id];
        $req = $this->bd->query($sql, $params);
        $res = $this->bd->recover($req, false);
        return $res;
    }
    public function countVentesByPersonnel($id)
    {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE personnel_id=:id";
        $params = [':id' => $id];
        $req = $this->bd->query($sql, $params);
        $res = $this->bd->recover($req);
        return $res['total'];
    }
    public function venteOfMonth($month, $year)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE MONTH(date_vente)=:month AND YEAR(date_vente)=:year";
        $params = [
            ':month' => $month,
            ':year' => $year
        ];
        $req = $this->bd->query($sql, $params);
        $res = $this->bd->recover($req, false);
        return $res;
    }
    //Numero de la derniere facture
    public function getLastInvoiceNumber()
    {
        $sql = "SELECT MAX(id) as last_id FROM invoice";
        $req = $this->bd->query($sql);
        $res = $this->bd->recover($req);
        return $res; // Retourne le prochain numéro de facture
    }
    //Add and invoice
    public function addInvoice($sale_id, $numero, $montant, $date_emission){ 
            $sql = "INSERT INTO invoice (sale_id, numero, montant, date_emission) VALUES (:sale_id, :numero, :montant, :date_emission)";
            $params = [
                ':sale_id' => $sale_id,
                ':numero' => $numero,
                ':montant' => $montant,
                ':date_emission' => $date_emission
            ];
            $res = $this->bd->insertion($sql, $params);
            return $res;

        
    }

    //Verification une facture  liée a cette vente a deja ete génerée
    public function alreadyGenerated($id)
    {
        $sql = "SELECT count(sale.id) as Nbre FROM sale, invoice WHERE sale.id=invoice.sale_id AND sale.id=:id;";
        $params = [
            ':id' => $id
        ];
        $res = $this->bd->query($sql, $params);
        $number=$this->bd->recover($res);
        return $number;
    }

    public function setIsFactured($id)
    {
        $sql = "UPDATE " . $this->table . " SET isfactured=1 WHERE id=:id";
        $params = [':id' => $id];
        $res = $this->bd->query($sql, $params);
        return $res;
    }
    public function setIsNotFactured($id)
    {
        $sql = "UPDATE " . $this->table . " SET isfactured=0 WHERE id=:id";
        $params = [':id' => $id];
        $res = $this->bd->query($sql, $params);
        return $res;
    }
    public function countVentes()
    {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table;
        $req = $this->bd->query($sql);
        $res = $this->bd->recover($req);
        return $res;
    }
    public function getLastVente()
    {
        $sql = "SELECT DISTINCT  sale.*, client.nom AS nomclient FROM " . $this->table . " JOIN personnel ON sale.personnel_id=personnel.id JOIN client ON sale.client_id=client.id JOIN sale_line ON sale.id=sale_line.sale_id  ORDER BY id DESC LIMIT 3";
        $req = $this->bd->query($sql);
        $res = $this->bd->recover($req, false);
        return $res;
    }
    public function findClientByVente($id){
        $sql="SELECT client.* FROM sale JOIN client ON client.id=sale.client_id WHERE sale.id=:id";
        $params = [':id' => $id];
        $req = $this->bd->query($sql, $params);
        $res = $this->bd->recover($req);
        return $res;
    }

}

// $v=new Vente();
// var_dump($v->alreadyGenerated(10));
?>