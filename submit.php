<?php
include "config.php";

if (!isset($_SESSION['cid'])) {
    header("Location: index.php");
    exit;
}

$cid = $_SESSION['cid'];

foreach($_POST as $key => $value){
    if(substr($key,0,1) == 'q'){
        $qid = substr($key,1);
        $selected = $value;

        $stmt = $conn->prepare("INSERT INTO answers (contestant_id, question_id, selected_option) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $cid, $qid, $selected);
        $stmt->execute();
    }
}

$conn->query("UPDATE contestants SET submit_time=NOW() WHERE id=$cid");
session_destroy();

echo "<h2>Thank you for completing the quiz!</h2>";
echo "<p>Your answers have been recorded.</p>";
echo "<a href='index.php'>Back to signup page</a>";
?>