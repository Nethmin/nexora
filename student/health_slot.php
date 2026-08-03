<?php
include "config/db.php";

$date = $_GET['date'];

$stmt = $pdo->prepare("SELECT preferred_time FROM health_requests WHERE preferred_date = ? AND status <> 'Rejected'");

$stmt->execute([$date]);

echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));