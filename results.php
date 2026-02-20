<?php
include "config.php";
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin.php");
    exit;
}

$sql = "SELECT c.id, c.name, c.church, c.group_type, 
        SUM(CASE WHEN a.selected_option = q.correct_option THEN 1 ELSE 0 END) AS score
        FROM contestants c
        JOIN answers a ON c.id = a.contestant_id
        JOIN questions q ON a.question_id = q.id
        GROUP BY c.id
        ORDER BY score DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leaderboard - St. James Bible Quiz</title>
</head>
<body>
<h2>Admin Leaderboard</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Church</th>
    <th>Group</th>
    <th>Score</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['church']; ?></td>
    <td><?php echo $row['group_type']; ?></td>
    <td><?php echo $row['score']; ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="download.php">Download Leaderboard as CSV</a>
</body>
</html>