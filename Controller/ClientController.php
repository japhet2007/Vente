<?php

require 'controller.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'add') {
	// Récupération des données du formulaire
	$nom = $_POST['nom'] ?? '';
	$prenom = $_POST['prenom'] ?? '';
	$tel = $_POST['tel'] ?? '';
	$email = $_POST['email'] ?? '';
	$sexe = $_POST['sexe'] ?? '';

	// Vérification des champs obligatoires
	if(empty($nom) || empty($prenom) || empty($tel) || empty($email) || empty($sexe)) {
		echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.']);
		exit;
	}

	// Appel du modèle Client
	$res = $clientModel->createUpdate($nom, $prenom, $email, $tel, $sexe);
	if(empty($res)) {
		echo json_encode(['success' => false, 'message' => "Erreur lors de l'ajout du client."]);
		exit;
	} else {
		echo json_encode(['success' => true, 'message' => 'Client ajouté avec succès.']);
		exit;
	}
}else
if($action=='findAll'){
	$res = $clientModel->find();
	if(!empty($res)){
		echo json_encode(['success'=>true, 'clients'=>$res]);
	}else{
		echo json_encode(['success'=>false, 'message'=>"Erreur"]);
	}
}else
if($action=='findClientByName'){

	$res = $clientModel->findByName($_POST['typed']);

	if(!empty($res)){
			echo json_encode(['success'=>true, 'clients'=>$res]);
	}else{
		echo json_encode(['success'=>false, 'message'=>"Aucun client trouve"]);
	}
}else
if($action=="delete"){
	$id = $_GET['id'];
    $res = $clientModel->delete($id);
    if (empty($res)) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression du personnel.']);
        exit;
    } else {
        echo json_encode(['success' => true, 'message' => 'suppression reussie']);
    }
}else
if($action=="count"){
    $nbre=$clientModel->countClients();
    echo json_encode(['success'=>true, 'number'=>$nbre]);
}