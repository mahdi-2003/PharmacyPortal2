<?php $title = 'Add User'; include __DIR__ . '/_header.php'; ?>
<form method="post" action="index.php?action=addUser">
    <?php csrfField(); ?>
    <label>Username <input name="user_name" maxlength="45" required></label>
    <label>Contact information <input name="contact_info" maxlength="200"></label>
    <label>Role <select name="user_type" required>
        <option value="patient">Patient</option>
        <option value="pharmacist">Pharmacist</option>
    </select></label>
    <button type="submit">Create User</button>
</form>
<?php include __DIR__ . '/_footer.php'; ?>
