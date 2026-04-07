<?php

include_once "pdo.php";

try {
    $db = (new DB())->connect();
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Ошибка подключения к БД: ' . $e->getMessage()]);
    exit;
}


// получаем данные для профессионалов
if (isset($_POST['action']) && $_POST['action'] === 'get_prof') {
    try {
        $stmt = $db->query("SELECT * FROM prof");
        $prof = $stmt->fetchAll();
        
        echo json_encode(['status' => 'success', 'prof' => $prof]);

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Ошибка: ' . $e->getMessage()]);
    }
    exit;
}



// получаем данные для услуг
if (isset($_POST['action']) && $_POST['action'] === 'get_services') {
    try {
        $stmt = $db->query("SELECT * FROM yclygi");
        $services = $stmt->fetchAll();

        echo json_encode(['status' => 'success', 'services' => $services]);

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Ошибка: ' . $e->getMessage()]);
    }
    exit;
}



// запись на консультацию
if (isset($_POST['action']) && $_POST['action'] === 'submit_consult') {
    try {
        $fam = $_POST['fam'] ;
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $birthdate = $_POST['birthdate'];
        $call_time = $_POST['call_time'];
        $service = $_POST['service'] ;

        $stmt = $db->prepare("INSERT INTO consultations (name, surname, phone, birthdate, call_time, service_direction) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $fam, $phone, $birthdate, $call_time, $service]);

        echo json_encode(['status' => 'success', 'message' => 'Заявка отправлена']);

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Ошибка: ' . $e->getMessage()]);
    }
    exit;
}

