<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $product  = $_POST['product'];
    $perf     = $_POST['performance'];
    $battery  = $_POST['battery_life'];
    $pack     = $_POST['packaging'];
    $value    = $_POST['value_for_money'];
    $recommend= $_POST['recommend'];
    $comment  = $_POST['comment'];

    $sql = "INSERT INTO feedback 
            (name, email, product, performance, battery_life, packaging, value_for_money, recommend, comment) 
            VALUES ('$name', '$email', '$product', '$perf', '$battery', '$pack', '$value', '$recommend', '$comment')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Feedback submitted successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
