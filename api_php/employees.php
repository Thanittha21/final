<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include "condb.php";

$uploadDir = "uploads/";  
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

try {
    $method = $_SERVER['REQUEST_METHOD'];

    // ------------------ GET ------------------
    if ($method === 'GET') {
        $stmt = $conn->prepare("SELECT * FROM employees ORDER BY emp_id DESC");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(["success" => true, "data" => $data]);
        exit;
    }

    // ------------------ POST ------------------
    if ($method === 'POST') {

        $action = $_POST['action'] ?? "";

        // ADD ----------------------------------------------------
        if ($action === "add") {

            $required = ['emp_id','first_name','last_name','address','phone'];
            foreach ($required as $field) {
                if (empty($_POST[$field])) {
                    echo json_encode(["success" => false, "message" => "กรุณากรอกข้อมูลให้ครบ"]);
                    exit;
                }
            }

            // Upload Image
            $imageName = "";
            if (!empty($_FILES['image']['name'])) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = time() . "_" . uniqid() . "." . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
            }

            $stmt = $conn->prepare("
                INSERT INTO employees (emp_id, first_name, last_name, address, phone, image)
                VALUES (:id, :fn, :ln, :ad, :ph, :img)
            ");
            $stmt->execute([
                ":id" => $_POST["emp_id"],
                ":fn" => $_POST["first_name"],
                ":ln" => $_POST["last_name"],
                ":ad" => $_POST["address"],
                ":ph" => $_POST["phone"],
                ":img" => $imageName
            ]);

            echo json_encode(["success" => true, "message" => "เพิ่มพนักงานสำเร็จ"]);
            exit;
        }

        // UPDATE ----------------------------------------------------
        if ($action === "update") {

            $emp_id = $_POST["emp_id"];

            // Check current image
            $stmt = $conn->prepare("SELECT image FROM employees WHERE emp_id = :id");
            $stmt->execute([":id" => $emp_id]);
            $oldImage = $stmt->fetchColumn();

            $imageName = $oldImage;

            // If new image uploaded
            if (!empty($_FILES["image"]["name"])) {

                if (!empty($oldImage) && file_exists($uploadDir . $oldImage)) {
                    unlink($uploadDir . $oldImage);
                }

                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = time() . "_" . uniqid() . "." . $ext;
                move_uploaded_file($_FILES["image"]["tmp_name"], $uploadDir . $imageName);
            }

            $stmt = $conn->prepare("
                UPDATE employees
                SET first_name = :fn, last_name = :ln, address = :ad, phone = :ph, image = :img
                WHERE emp_id = :id
            ");
            $stmt->execute([
                ":fn" => $_POST["first_name"],
                ":ln" => $_POST["last_name"],
                ":ad" => $_POST["address"],
                ":ph" => $_POST["phone"],
                ":img" => $imageName,
                ":id" => $emp_id
            ]);

            echo json_encode(["success" => true, "message" => "แก้ไขพนักงานสำเร็จ"]);
            exit;
        }

        // DELETE ----------------------------------------------------
        if ($action === "delete") {

            $emp_id = $_POST["emp_id"];

            $stmt = $conn->prepare("SELECT image FROM employees WHERE emp_id = :id");
            $stmt->execute([":id" => $emp_id]);
            $img = $stmt->fetchColumn();

            if (!empty($img) && file_exists($uploadDir . $img)) {
                unlink($uploadDir . $img);
            }

            $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = :id");
            $stmt->execute([":id" => $emp_id]);

            echo json_encode(["success" => true, "message" => "ลบพนักงานสำเร็จ"]);
            exit;
        }

        echo json_encode(["success" => false, "message" => "ไม่มี action ที่รองรับ"]);
    }

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "ERROR: " . $e->getMessage()
    ]);
}
?>