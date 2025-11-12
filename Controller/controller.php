<?php
    require_once '../Model/Client.php';
    require_once '../Model/Personnel.php';
    require_once '../Model/Categorie.php';
    require_once '../Model/Fournisseur.php';
    require_once '../Model/Produit.php';
    require_once '../Model/LigneVente.php';
    require_once '../Model/Vente.php';

    $clientModel = new Client();
    $personnelModel = new Personnel();      
    $categorieModel = new Categorie();
    $fournisseurModel = new Fournisseur();
    $produitModel = new Produit();
    $ligneVenteModel = new LigneVente();
    $venteModel = new Vente();

?>