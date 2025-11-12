<?php
require 'controller.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
    if ($action == 'add') {
    // header('Content-Type: application/json');

    $nom = $_POST['intitule'] ?? '';

    if (empty($nom)) {
        echo json_encode(['success' => false, 'message' => 'Le nom de la categorie est obligatoire.']);
        exit;
    }
    $res = $categorieModel->createUpdate($nom);

    if (empty($res)) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de la categorie.']);
        exit;
    } else {
        echo json_encode(['success' => true, 'message' => 'Insertion reussie']);
    }
} else
    if ($action == 'update') {
        extract($_POST);
        $res = $categorieModel->createUpdate($name, $id);
    } else
        if ($action == 'delete') {
            $id = $_GET['id'];
            $res = $categorieModel->delete($id);
            if (empty($res)) {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression du client.']);
                exit;
            } else {
                echo json_encode(['success' => true, 'message' => 'suppression reussie du client']);
            }

        } else
            if ($action == 'findAll') {
                $res = $categorieModel->find();
                if (empty($res)) {
                    echo json_encode(['success' => false, 'message' => 'Aucune categorie trouvée.']);
                    exit;
                } else {
                    echo json_encode(['success' => true, 'categories' => $res]);
                    exit;
                }
            }
?>