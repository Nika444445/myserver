<?php

include_once "pdo.php";

$db = new DB();
$pdo = $db->connect();

// получаем данные для профессионалов
if (($_POST['action'] ) === 'get_prof') {
    try {
        $stmt = $pdo->query("SELECT * FROM prof");
        $prof = $stmt->fetchAll();
        
        echo json_encode(['status' => 'success', 'prof' => $prof]);

    } catch (PDOException $e) {
        die('Ошибка get_prof: ' . $e->getMessage());
    }
    exit;
}



// получаем данные для услуг
if (($_POST['action'] ) === 'get_services') {
    try {
        $stmt = $pdo->query("SELECT * FROM yclygi");
        $services = $stmt->fetchAll();

        echo json_encode(['status' => 'success', 'services' => $services]);

    } catch (PDOException $e) {
        die('Ошибка get_services: ' . $e->getMessage());
    }
    exit;
}



// запись на консультацию
if (($_POST['action'] ) === 'submit_consult') {
    try {
        $fam = $_POST['fam'] ;
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $birthdate = $_POST['birthdate'];
        $call_time = $_POST['call_time'];
        $service = $_POST['service'] ;

        $stmt = $pdo->prepare("INSERT INTO consultations (name, surname, phone, birthdate, call_time, service_direction) VALUES (?, ?, ?, ?, ?, ?)");
        
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $fam);
        $stmt->bindParam(3, $phone);
        $stmt->bindParam(4, $birthdate);
        $stmt->bindParam(5, $call_time);
        $stmt->bindParam(6, $service);
        $stmt->execute();

        echo json_encode(['status' => 'success', 'message' => 'Заявка отправлена']);

    } catch (PDOException $e) {
        die('Ошибка submit_consult: ' . $e->getMessage());
    }
}

?>