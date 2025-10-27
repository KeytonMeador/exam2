<?php
// Select columns from products table

function returnProducts(){
    require "db.php";
    $sql = "SELECT * FROM products";
    $statement = $conn -> query($sql);
    $products = $statement -> fetchAll();
}

returnProducts();

// // Return information 
// function getInfo()
// {
//     //$stmt = $pdo->prepare("SELECT first_name, last_name, order_count, total_spent FROM customers, customer_totals;");
//     //$stmt->execute();
// }
