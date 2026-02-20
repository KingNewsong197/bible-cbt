<?php include "config.php"; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['name'];
    $church = $_POST['church'];
    $group  = $_POST['group'];

    // Limit: 2 per church per group
    $stmt = $conn->prepare(
        "SELECT COUNT(*) FROM contestants WHERE church=? AND group_type=?"
    );
    $stmt->bind_param("ss", $church, $group);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count >= 2) {
        $error = "This church already has 2 contestants in this group.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO contestants (name, church, group_type, start_time)
            VALUES (?, ?, ?, NOW())"
        );
        $stmt->bind_param("sss", $name, $church, $group);
        $stmt->execute();

        $_SESSION['cid']    = $stmt->insert_id;
        $_SESSION['name']   = $name;
        $_SESSION['church'] = $church;
        $_SESSION['group']  = $group;

        header("Location: quiz.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>St. James Bible Quiz</title>
  <link rel="stylesheet" href="assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
  <h1><i class="fas fa-book"></i> St. James Bible Quiz</h1>

  <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="post">
    <div class="form-group">
      <i class="fas fa-user"></i>
      <input type="text" name="name" placeholder="Full Name" required>
    </div>

    <div class="form-group">
      <i class="fas fa-church"></i>
      <input type="text" name="church" placeholder="Church Name" required>
    </div>

    <div class="form-group">
      <i class="fas fa-users"></i>
      <select name="group" required>
        <option value="">Select Group</option>
        <option value="Youth-Star">Youth-Star</option>
        <option value="Adult">Adult</option>
      </select>
    </div>

    <button type="submit">Start Quiz <i class="fas fa-arrow-right"></i></button>
  </form>
</div>
</body>
</html>
