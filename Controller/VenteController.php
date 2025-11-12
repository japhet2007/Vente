<?php

require 'controller.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';
if ($action == 'add') {

    extract($_POST);
    // Récupération des données du formulaire
    $panier = isset($_POST['panier']) ? $_POST['panier'] : [];
    $total = $_POST['total'] ?? '';
    $personnel = $_POST['personnel'] ?? '';
    $client = $_POST['client'] ?? '';


    // Vérification des champs obligatoires
    // if (empty($panier) || empty($personnel) || empty($total)) {
    //     echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.']);
    //     exit;
    // }

    // Appel du modèle Vente
    $id = $venteModel->createUpdate($personnel, $client, $total);

    // echo $id;

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => "Erreur lors de la creation de la vente."]);
    } else {
        foreach ($panier as $vente) {
            $id1 = $ligneVenteModel->createUpdate($id, $vente['id'], $vente['qtecmd'], $vente['totalligne']);
            
        }
        if ($id1) {
            echo json_encode(['success' => true, 'message' => "Vente ajoutee avec succes"]);
        } else {
            echo json_encode(['success' => true, 'message' => "Mauvais"]);
        }

    }
} else
if ($action == 'findAll') {
        $res = $venteModel->find();
        if (!empty($res)) {
            echo json_encode(['success' => true, 'ventes' => $res]);
        } else {
            echo json_encode(['success' => false, 'message' => "Erreur"]);
        }
} else
if ($action == "alreadyGenerated") {

    $id = htmlspecialchars($_GET['id']);
    $res = $venteModel->alreadyGenerated($id);

    if ($res) {
        echo json_encode(['success' => true, 'nombre' => $res->Nbre]);
    } else {
        echo json_encode(['success' => false, 'message' => "Erreur lors de la recuperation"]);
    }

} else
if($action=="delete"){
    $id=htmlspecialchars($_GET['id']);
    $res=$venteModel->delete($id);
    if($res){
        echo json_encode(['success'=>true, 'message'=>"Vente supprimee avec succes"]);
    }else{
        echo json_encode(['success'=>false, 'message'=>"Erreur lors de la suppression"]);
    }
}else
if($action=="count"){
    $nbre=$venteModel->countVentes();
    echo json_encode(['success'=>true, 'number'=>$nbre]);
}else
if($action=="getLastVente"){
    $res = $venteModel->getLastVente();
        if (!empty($res)) {
            echo json_encode(['success' => true, 'lastSells' => $res]);
        } else {
            echo json_encode(['success' => false, 'message' => "Erreur"]);
        }
}