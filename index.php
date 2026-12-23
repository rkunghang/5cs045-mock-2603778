<?php


// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['snackName'], $_POST['price'])) {
//     $snackName = trim($_POST['snackName']);
//     $price = $_POST['price'];

//     if (!empty($snackName) && is_numeric($price)) {
//         $stmt = $pdo->prepare("INSERT INTO exam_snacks (snackName, price) VALUES (:snackName, :price)");
//         $stmt->bindParam(':snackName', $snackName, PDO::PARAM_STR);
//         $stmt->bindParam(':price', $price);
//         $stmt->execute();

//         header("Location: index.php");
//         exit();
//     }
// }

// $stmt = $pdo->query("SELECT * FROM exam_snacks");
// $snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
// ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Snacks</title>
    
</head>
<body>

    <div class="form-container">
        <h2>Add a Snack</h2>
        <form action="index.php" method="POST">
            <label for="snackName">Snack Name:</label><br>
            <input type="text" id="snackName" name="snackName" required><br><br>

            <label for="price">Price:</label><br>
            <input type="number" id="price" name="price" step="0.01" required><br><br>

            <button type="submit">Add Snack</button>
        </form>
    </div>

    <h2>Snacks List</h2>
    <div class="card-container">
        <?php foreach ($snacks as $snack): ?>
            <div class="card">
                <h3><?= htmlspecialchars($snack['snackName']) ?></h3>
                <p>Price: $<?= htmlspecialchars(number_format((float)$snack['price'], 2)) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
