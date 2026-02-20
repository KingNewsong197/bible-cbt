<?php
include "config.php";
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin.php");
    exit;
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=leaderboard.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['Name', 'Church', 'Group', 'Score']);

$sql = "SELECT c.name, c.church, c.group_type, 
        SUM(CASE WHEN a.selected_option = q.correct_option THEN 1 ELSE 0 END) AS score
        FROM contestants c
        JOIN answers a ON c.id = a.contestant_id
        JOIN questions q ON a.question_id = q.id
        GROUP BY c.id
        ORDER BY score DESC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    fputcsv($out, [$row['name'], $row['church'], $row['group_type'], $row['score']]);
}

fclose($out);
exit;
?>