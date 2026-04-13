<?php
include "connection.php";
try {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["btn_form"])) {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $course = trim($_POST["course"] ?? "");

        $sql = "INSERT INTO students (name, email, course) VALUES (:name, :email, :course)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':course' => $course,
        ]);

        echo "Form data inserted!<br>";
    }
} catch (PDOException $e) {
    echo "Form insertion failed: " . $e->getMessage() . "<br>";
}
?>