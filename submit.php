<?php
$name = $_POST['name'];
$age = $_POST['age'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$nation = $_POST['nation'];
$department = $_POST['department'];
$year = $_POST['year'];
$subjects = $_POST['subjects'];
$oaths = isset($_POST['oath']) ? $_POST['oath'] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thread Recorded – White Tower Collegium</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<section class="registry-container">
    <h2 class="dark-title">Your Thread is Now Bound to the Ledger</h2>
    <p class="lore-line">“In shadow or in light, the Tower remembers.”</p>

    <p><strong>Name:</strong> <?= $name ?></p>
    <p><strong>Age:</strong> <?= $age ?></p>
    <p><strong>Phone:</strong> <?= $phone ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Nation:</strong> <?= $nation ?></p>
    <p><strong>Department:</strong> <?= $department ?></p>
    <p><strong>Year (Circle):</strong> <?= $year ?></p>
    <p><strong>Subjects:</strong> <?= nl2br($subjects) ?></p>

    <p><strong>Oaths Taken:</strong></p>
    <ul>
        <?php foreach ($oaths as $o): ?>
            <li><?= $o ?></li>
        <?php endforeach; ?>
    </ul>

</section>

</body>
</html>
