<?php $title = 'Add Prescription'; include __DIR__ . '/_header.php'; ?>
<form method="post" action="index.php?action=addPrescription">
    <?php csrfField(); ?>
    <label>Patient username <input name="patient_username" maxlength="45" required></label>
    <label>Medication ID <input type="number" name="medication_id" min="1" required></label>
    <label>Dosage instructions <textarea name="dosage_instructions" maxlength="200"></textarea></label>
    <label>Quantity <input type="number" name="quantity" min="1" required></label>
    <button type="submit">Add Prescription</button>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
