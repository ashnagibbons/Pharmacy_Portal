<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Low Stock | Pharmacy Portal 2.0</title>
</head>
<body>
    <header>
        <h1>Low Stock</h1>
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
        <form method="get" action="index.php">
            <input type="hidden" name="action" value="lowStock">
            <label>Threshold
                <input type="number" name="threshold" min="0" required
                       value="<?= htmlspecialchars((string) ($_GET['threshold'] ?? '10'), ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <button type="submit">Show</button>
        </form>

        <?php if (!empty($error)): ?>
            <p style="color:red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($lowStock === null): ?>
            <p>Enter a threshold to see medications at or below that quantity.</p>
        <?php elseif (empty($lowStock)): ?>
            <p>No medications at or below this threshold.</p>
        <?php else: ?>
            <table border="1" cellpadding="6">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medication</th>
                        <th>Dosage</th>
                        <th>Manufacturer</th>
                        <th>Quantity Available</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStock as $row): ?>
                        <tr>
                            <?php foreach (['medicationID', 'medicationName', 'dosage', 'manufacturer', 'quantityAvailable'] as $field): ?>
                                <td><?= htmlspecialchars((string) ($row[$field] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>