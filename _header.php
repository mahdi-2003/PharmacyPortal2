<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a class="brand" href="index.php">Pharmacy Portal 2.0</a>
    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="index.php?action=addUser">Add User</a>
        <a href="index.php?action=addPrescription">Add Prescription</a>
        <a href="index.php?action=viewPrescription">Prescriptions</a>
        <a href="index.php?action=viewInventory">Inventory</a>
        <a href="index.php?action=patientHistory">Patient History</a>
        <a href="index.php?action=lowStock">Low Stock</a>
        <a href="index.php?action=processSale">Process Sale</a>
    </nav>
</header>
<main>
    <h1><?= e($title) ?></h1>
    <?php if (isset($_SESSION['flash'])): ?>
        <p class="success" role="status"><?= e($_SESSION['flash']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
