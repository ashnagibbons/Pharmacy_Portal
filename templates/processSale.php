<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Process Sale | Pharmacy Portal 2.0</title>
</head>

<body>
    <header>
        <h1>Process Sale</h1>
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
        <?php /* The controller sets $error (validation or a SIGNAL message from PROCESSSALE) or $success. */ ?>
        <?php if (!empty($error)): ?>
            <p style="color:red">Sale not processed: <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <p>No changes were made to Sales or Inventory.</p>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <p style="color:green"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
            <p><a href="index.php?action=viewInventory">View updated inventory</a></p>
        <?php endif; ?>

        <?php
        // Refill the form after an error so the user can adjust it; clear it after a success.
        $keep = !empty($error);
        $oldPrescription = $keep ? (string) ($_POST['prescription_id'] ?? '') : '';
        $oldQuantity = $keep ? (string) ($_POST['quantity_sold'] ?? '') : '';
        ?>

        <form method="post" action="index.php?action=processSale">
            <label>Prescription ID
                <input type="number" name="prescription_id" min="1" required
                       value="<?= htmlspecialchars($oldPrescription, ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <p></p>
            <label>Quantity sold
                <input type="number" name="quantity_sold" min="1" required
                       value="<?= htmlspecialchars($oldQuantity, ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <p></p>
            <button type="submit">Process Sale</button>
        </form>
    </main>
</body>

</html>