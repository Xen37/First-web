<?php
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "my_database";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$email    = trim($_POST['email']);
$password = trim($_POST['password']);

$stmt = $conn->prepare("SELECT username FROM users WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    $conn->close();

    $conn2 = new mysqli($servername, $db_username, $db_password, $dbname);
    $check = $conn2->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    $exists = $check->num_rows > 0;
    $check->close();
    $conn2->close();

    header($exists ? "Location: login.html?error=wrongpass" : "Location: login.html?error=notfound");
    exit();
}

$stmt->bind_result($username);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

  <script>
    sessionStorage.setItem("dh_logged_in", "1");
    sessionStorage.setItem("dh_username", <?php echo json_encode($username); ?>);
    window.location.href = "index.html";
  </script>
