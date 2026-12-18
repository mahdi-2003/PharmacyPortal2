<?php $title = 'All Prescriptions'; include __DIR__ . '/_header.php'; ?>
<?php renderTable($prescriptions, [
    'prescriptionId' => 'ID', 'userId' => 'Patient ID', 'medicationId' => 'Medication ID',
    'medicationName' => 'Medication', 'prescribedDate' => 'Date',
    'dosageInstructions' => 'Instructions', 'quantity' => 'Quantity', 'refillCount' => 'Refills'
], 'No prescriptions found.'); ?>
<?php include __DIR__ . '/_footer.php'; ?>
