<?php $title = 'Process Sale'; include __DIR__ . '/_header.php'; ?>
<form method="post" action="index.php?action=processSale">
    <?php csrfField(); ?>
    <label>Prescription ID <input type="number" name="prescription_id" min="1" required></label>
    <label>Quantity sold <input type="number" name="quantity_sold" min="1" required></label>
    <button type="submit">Process Sale</button>
</form>
<p><a href="index.php?action=viewInventory">Check inventory</a> or
<a href="index.php?action=viewPrescription">view prescription IDs</a>.</p>
<?php include __DIR__ . '/_footer.php'; ?>
