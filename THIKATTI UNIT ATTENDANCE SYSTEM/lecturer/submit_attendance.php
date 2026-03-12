<?php
require '../config.php';
header('Content-Type: application/json');

if(empty($_SESSION['trainer'])){
    echo json_encode(['success'=>false, 'message'=>'Unauthorized']);
    exit;
}

$trainer_id = $_SESSION['trainer']['id'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $class_id = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
    $unit_id = isset($_POST['unit_id']) ? (int)$_POST['unit_id'] : 0;
    $week = isset($_POST['week']) ? (int)$_POST['week'] : 0;
    $lesson = $_POST['lesson'] ?? '';
    $statuses = isset($_POST['status']) ? $_POST['status'] : [];

    if(!$class_id || !$unit_id || !$week || !$lesson || empty($statuses)){
        echo json_encode(['success'=>false, 'message'=>'Missing required fields or no students marked.']);
        exit;
    }

    // Get Unit Code
    $uStmt = $conn->prepare("SELECT code FROM units WHERE id = ?");
    $uStmt->execute([$unit_id]);
    $uRes = $uStmt->fetch();
    if(!$uRes){
        echo json_encode(['success'=>false, 'message'=>'Invalid Unit']);
        exit;
    }
    $unit_code = $uRes['code'];

    try {
        // Prepare statements
        $stmtCheck = $conn->prepare("SELECT id FROM attendance WHERE student_id = ? AND unit_id = ? AND week = ? AND lesson = ?");
        $stmtInsert = $conn->prepare("INSERT INTO attendance (student_id, unit_id, unit_code, trainer_id, week, lesson, status, attendance_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmtUpdate = $conn->prepare("UPDATE attendance SET status = ?, trainer_id = ?, attendance_date = NOW() WHERE id = ?");

        foreach($statuses as $student_id => $statusVal){
            $student_id = (int)$student_id;
            // Ensure status matches Enum 'Present'/'Absent'
            $status = ($statusVal == 'present') ? 'Present' : 'Absent';

            // Check if record exists
            $stmtCheck->execute([$student_id, $unit_id, $week, $lesson]);
            $res = $stmtCheck->fetch();

            if($res){
                // Update existing record
                $att_id = $res['id'];
                $stmtUpdate->execute([$status, $trainer_id, $att_id]);
            } else {
                // Insert new record
                $stmtInsert->execute([$student_id, $unit_id, $unit_code, $trainer_id, $week, $lesson, $status]);
            }
        }

        echo json_encode(['success'=>true, 'message'=>'Attendance submitted successfully.']);
    } catch (Exception $e) {
        echo json_encode(['success'=>false, 'message'=>'Database error: '.$e->getMessage()]);
    }
} else {
    echo json_encode(['success'=>false, 'message'=>'Invalid request method']);
}
?>
