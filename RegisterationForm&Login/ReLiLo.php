<?php
session_start();
require "db.php";

/* REGISTER */
if (isset($_POST['register'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $department = $_POST['department'];
    $gender = $_POST['gender'] ?? "";
    $notes = $_POST['notes'];

    $hobbies = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : "";

    $sql = "INSERT INTO user (fname,lname,email,username,password,department,gender,hobbies,notes)
            VALUES (?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss",
        $fname,$lname,$email,$username,$password,$department,$gender,$hobbies,$notes
    );

    if ($stmt->execute()) {
        $_SESSION['message'] = "registered";
        header("Location: veiw.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

/* LOGIN */
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['user'] = $username;
        $_SESSION['message'] = "login";
        header("Location: veiw.php");
        exit();
    } else {
        echo "<script>alert('❌ User not found. Please create an account'); window.location='Login.html';</script>";
    }
}

/* LOGOUT  */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: Login.html");
    exit();
}
?>
<!--The name ReLiLo came from the php holding the 3 main parts REgistration LogIn and LogOut>