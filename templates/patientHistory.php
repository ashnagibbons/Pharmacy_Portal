<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Patient History — Student TODO | Pharmacy Portal 2.0</title>
</head>

<body>
    <header>
        <h1>Patient History — Student TODO</h1>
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
        <form method="get" action="index.php"><input type="hidden" name="action" value="patientHistory">
            <label>Patient ID <input type="number" name="patient_id" min="1" required></label><button
                type="submit">Search</button>
        </form>

         <?php if (!empty($error)): ?>
            <p style="color:red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($history === null): ?>
            <p>Enter the ID of a current patient.</p>
        <?php elseif (empty($history)): ?>
            <p>No history for this patient.</p>
        <?php else: ?>
            <table border="1" cellpadding="6">
                <thead>
                    <tr>
                        <th>Prescription ID</th>
                        <th>Medication</th>
                        <th>Dosage</th>
                        <th>Prescribed Date</th>
                        <th>Instructions</th>
                        <th>Quantity</th>
                        <th>Refills</th>
                    </tr>
                </thead>
                <tbody>
                        <?php foreach ($history as $row): ?>
                        <tr>
                            <?php foreach (['prescriptionID', 'medicationName', 'dosage', 'prescribedDate', 'dosageInstructions', 'quantity', 'refillCount'] as $field): ?>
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