<?php $title = 'Patient History'; include __DIR__ . '/_header.php'; ?>
<form method="get" action="index.php">
    <input type="hidden" name="action" value="patientHistory">
    <label>Patient ID <input type="number" name="patient_id" min="1" value="<?= e($patientId) ?>" required></label>
    <button type="submit">Search</button>
</form>
<?php if ($history !== null): ?>
    <h2>Prescriptions for patient #<?= e($patientId) ?></h2>
    <?php renderTable($history, [
        'prescriptionId' => 'ID', 'userName' => 'Patient', 'medicationName' => 'Medication',
        'prescribedDate' => 'Date', 'dosageInstructions' => 'Instructions',
        'quantity' => 'Quantity', 'refillCount' => 'Refills'
    ], 'No prescriptions for this patient.'); ?>
<?php endif; ?>
<?php include __DIR__ . '/_footer.php'; ?>
