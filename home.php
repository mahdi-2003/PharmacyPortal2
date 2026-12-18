<?php $title = 'Pharmacy Portal 2.0'; include __DIR__ . '/_header.php'; ?>
<p>Manage fictional patients, prescriptions, medication inventory and sales.</p>
<div class="cards">
    <a href="index.php?action=addUser">Add User</a>
    <a href="index.php?action=addPrescription">Add Prescription</a>
    <a href="index.php?action=viewPrescription">View Prescriptions</a>
    <a href="index.php?action=viewInventory">View Inventory</a>
    <a href="index.php?action=patientHistory">Patient History</a>
    <a href="index.php?action=lowStock">Low Stock</a>
    <a href="index.php?action=processSale">Process Sale</a>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
