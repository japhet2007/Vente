<?php
require_once '../Model/Database.php';
$db = new Database();
$table = 'client';

$clients = [
    [
        'nom' => 'Dupont',
        'prenom' => 'Jean',
        'email' => 'jean.dupont@example.com',
        'telephone' => '0601010101'
    ],
    [
        'nom' => 'Martin',
        'prenom' => 'Claire',
        'email' => 'claire.martin@example.com',
        'telephone' => '0602020202'
    ],
    [
        'nom' => 'Nguyen',
        'prenom' => 'Thi',
        'email' => 'thi.nguyen@example.com',
        'telephone' => '0603030303'
    ]
];

foreach ($clients as $c) {
    $sql = "INSERT INTO $table (nom, prenom, email, telephone) VALUES (:nom, :prenom, :email, :telephone)";
    $params = [
        ':nom' => $c['nom'],
        ':prenom' => $c['prenom'],
        ':email' => $c['email'],
        ':telephone' => $c['telephone']
    ];
    $db->insertion($sql, $params);
}
echo "3 clients insérés avec succès.";
?>
