<?php
require 'connect.php';

exam_books

$exam_books = $pdo->query('SELECT * FROM `exam_books` WHERE 1');

$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    
    <title>Library</title> 
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Books</h1> 

    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add New</a>
    </nav>

    <main>
        <div>
        <h2>My books</h2> 
        <p>Here are my books.</p>

        <button class="mybtn">Blue Button</button>

        <table>
            <tr>
                <th>notebook</th>
                
            </tr>

            <?php foreach ($items as $item) { ?>
                <tr>
                    <td><?= htmlspecialchars($item['Notes']) ?></td>
                    <td><?= htmlspecialchars($item['Story']) ?></td>
                    <?php ?>
                   
                </tr>
            <?php 
 if (PHP_SAPI === 'cli-server') { 
 
    $host = '127.0.0.1;port=3307';
} else {

$host = 'localhost';

}
$db = 'np03cs4s260035';
$user = 'np03cs4s260035'; 
$pass = 'CQFgFSRUU9QkvK';
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
 ?>
        </table>
      

    </main>
</body>
</html>