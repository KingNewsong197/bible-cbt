<?php
include "config.php";

if (!isset($_SESSION['cid'])) {
    header("Location: index.php");
    exit;
}

$cid = $_SESSION['cid'];
$name = $_SESSION['name'];
$church = $_SESSION['church'];
$group = $_SESSION['group'];

$questions_result = $conn->query("SELECT * FROM questions WHERE group_type='$group' ORDER BY section, id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>St. James Bible Quiz</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<h2>St. James Bible Quiz</h2>

<div>
    <strong><?php echo $name; ?></strong><br>
    <small><?php echo $church; ?></small>
</div>

<h3 id="timer"></h3>

<form id="quizForm" method="post" action="submit.php">
<?php
$current_section = "";
while($q = $questions_result->fetch_assoc()) {

    if($current_section != $q['section']){
        echo "<h3><i class='fas fa-book-open'></i> {$q['section']} - {$q['book_name']}</h3>";
        $current_section = $q['section'];
    }
?>
<div class="question fade-in">
    <p><?php echo $q['question']; ?></p>

    <label><input type="radio" name="q<?php echo $q['id']; ?>" value="A"> <?php echo $q['option_a']; ?></label><br>
    <label><input type="radio" name="q<?php echo $q['id']; ?>" value="B"> <?php echo $q['option_b']; ?></label><br>
    <label><input type="radio" name="q<?php echo $q['id']; ?>" value="C"> <?php echo $q['option_c']; ?></label><br>
    <label><input type="radio" name="q<?php echo $q['id']; ?>" value="D"> <?php echo $q['option_d']; ?></label>
</div>
<?php } ?>
<button type="submit">Submit Quiz</button>
</form>

<script src="assets/script.js"></script>
</body>
</html>