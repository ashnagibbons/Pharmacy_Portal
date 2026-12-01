<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Medication Inventory | Pharmacy Portal 2.0</title>
    </head>
<body>
    <header><h1>Medication Inventory</h1>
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
    <?php /* TODO: controller passes $inventory rows from medicationInventory(). */ ?>
                <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Medication ID</th>
                    <th>Medication</th>
                    <th>Dosage</th>
                    <th>Manufacturer</th>
                    <th>Quantity Available</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($inventory ?? []) as $i): ?>
                    <tr>
                        <?php foreach (['medicationID', 'medicationName', 'dosage', 'manufacturer', 'quantityAvailable'] as $field): ?>
                            <td><?= htmlspecialchars((string) ($i[$field] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table><?php if (empty($inventory)): ?>  
            <p>No inventory found.</p><?php endif; ?>
    </main>
</body>
</html>
