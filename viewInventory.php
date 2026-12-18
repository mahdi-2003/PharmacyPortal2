<?php $title = 'Medication Inventory'; include __DIR__ . '/_header.php'; ?>
<?php renderTable($inventory, [
    'medicationId' => 'ID', 'medicationName' => 'Medication', 'dosage' => 'Dosage',
    'manufacturer' => 'Manufacturer', 'quantityAvailable' => 'Available'
], 'No inventory records found.'); ?>
<?php include __DIR__ . '/_footer.php'; ?>
