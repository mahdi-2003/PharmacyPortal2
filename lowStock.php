<?php $title = 'Low Stock'; include __DIR__ . '/_header.php'; ?>
<form method="get" action="index.php">
    <input type="hidden" name="action" value="lowStock">
    <label>Stock threshold <input type="number" name="threshold" min="0" value="<?= e($threshold) ?>" required></label>
    <button type="submit">Show</button>
</form>
<h2>Stock at or below <?= e($threshold) ?></h2>
<?php renderTable($inventory, [
    'medicationId' => 'ID', 'medicationName' => 'Medication', 'dosage' => 'Dosage',
    'manufacturer' => 'Manufacturer', 'quantityAvailable' => 'Available'
], 'No medications meet this threshold.'); ?>
<?php include __DIR__ . '/_footer.php'; ?>
