<?php
// include_once "pdo.php";

// if ($_GET !== null) {

//     try {
//         $db = (new DB())->connect();
//     } catch (PDOException $e) {
//         echo json_encode(['status' => 'error', 'message' => 'Ошибка подключения к БД: ' . $e->getMessage()]);
//         exit;
//     }

//     $action = $_GET['action'] ?? '';

//     if ($action === 'get_services') {
//         $stmt = $db->prepare("SELECT * FROM yclygi");
//         $stmt->execute();
//     } else {
//         $stmt = $db->prepare("SELECT * FROM prof");
//         $stmt->execute();
//     }

//     $results = $stmt->fetchAll();
//     echo json_encode($results);
// } else {
//     return false;
// }
