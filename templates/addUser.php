<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add User | Pharmacy Portal 2.0</title>
</head>

<body>
    <header>
        <h1>Add User</h1>
        <nav>
            <a href="index.php">Home</a>
            | <a href="index.php?action=addUser">Add User</a>
            | <a href="index.php?action=addPrescription">Add Prescription</a>
            | <a href="index.php?action=viewPrescription">View Prescriptions</a>
            | <a href="index.php?action=patientHistory">Patient History</a>
            | <a href="index.php?action=viewInventory">Inventory</a>
            | <a href="index.php?action=lowStock">Low Stock</a>
            | <a href="index.php?action=processSale">Process Sale</a>
        </nav>
    </header>
    <main>
        <?php /* The controller sets $error (validation/duplicate) or $success (new user ID). */ ?>
        <?php if (!empty($error)): ?>
            <p style="color:red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <p style="color:green"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php
        // Refill the form after an error so the user can fix it; clear it after a success.
        $keep = !empty($error);
        $oldName = $keep ? (string) ($_POST['user_name'] ?? '') : '';
        $oldContact = $keep ? (string) ($_POST['contact_info'] ?? '') : '';
        $oldType = $keep ? (string) ($_POST['user_type'] ?? 'patient') : 'patient';
        ?>

        <form method="post" action="index.php?action=addUser">
            <label>Username
                <input name="user_name" required maxlength="100"
                       value="<?= htmlspecialchars($oldName, ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <p></p>
            <label>Contact
                <input name="contact_info" maxlength="200"
                       value="<?= htmlspecialchars($oldContact, ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <p></p>
            <label>Role
                <select name="user_type">
                    <option value="patient" <?= $oldType === 'patient' ? 'selected' : '' ?>>Patient</option>
                    <option value="pharmacist" <?= $oldType === 'pharmacist' ? 'selected' : '' ?>>Pharmacist</option>
                </select>
            </label>
            <p></p>
            <button type="submit">Create User</button>
        </form>
    </main>
</body>

</html>