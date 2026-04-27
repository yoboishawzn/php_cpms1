<?php
include 'config.php';
session_start();

// Simple admin check (you can enhance this)
$is_admin = true; // Set based on your authentication system

if (!$is_admin) {
    header('Location: view_entries.php');
    exit;
}

$success = false;
$message = '';

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $property_id = $_POST['property_id'];
    $action = $_POST['action'];
    $admin_remarks = $_POST['admin_remarks'] ?? '';
    
    if ($action == 'approve') {
        $sql = "UPDATE properties SET 
            contract_status = 'Active',
            last_renewal_date = CURDATE(),
            renewal_approved_by = 'Admin',
            renewal_remarks = CONCAT(IFNULL(renewal_remarks, ''), '\n---\nApproved on ', CURDATE(), ': ', '$admin_remarks')
            WHERE id = $property_id";
        
        if ($conn->query($sql)) {
            $message = "✅ Contract renewed successfully!";
            $success = true;
        }
    } elseif ($action == 'reject') {
        // Revert to previous contract dates
        $sql = "UPDATE properties SET 
            contract_status = 'Active',
            contract_start = previous_contract_start,
            contract_expiry = previous_contract_expiry,
            renewal_remarks = CONCAT(IFNULL(renewal_remarks, ''), '\n---\nRejected on ', CURDATE(), ': ', '$admin_remarks')
            WHERE id = $property_id";
        
        if ($conn->query($sql)) {
            $message = "❌ Renewal request rejected. Contract reverted to previous dates.";
            $success = true;
        }
    }
}

// Get all pending renewal requests
$pending = $conn->query("SELECT * FROM properties WHERE contract_status = 'Pending Renewal' ORDER BY renewal_request_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Pending Renewals</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f4c5c',
                        accent: '#eb5c20',
                    },
                    fontFamily: { inter: ['Inter','sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-inter">
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-primary">Admin - Contract Renewal Requests</h1>
        <a href="view_entries.php" class="text-primary font-medium">← Back to Properties</a>
    </div>
    
    <?php if ($message): ?>
        <div class="mb-6 p-4 <?= $success ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' ?> border rounded-xl">
            <?= $message ?>
        </div>
    <?php endif; ?>
    
    <?php if ($pending->num_rows == 0): ?>
        <div class="bg-white rounded-xl p-8 text-center">
            <i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i>
            <p class="text-gray-500">No pending renewal requests.</p>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php while($row = $pending->fetch_assoc()): ?>
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border-l-4 border-accent">
                    <div class="p-5">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-semibold text-primary"><?= htmlspecialchars($row['property_id']) ?></h3>
                                <p class="text-sm text-gray-600"><?= htmlspecialchars($row['building_name']) ?> - Unit <?= htmlspecialchars($row['unit_number']) ?></p>
                            </div>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                Requested: <?= $row['renewal_request_date'] ?>
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 text-sm">
                            <div>
                                <strong>New Start:</strong><br>
                                <?= htmlspecialchars($row['contract_start'] ?? 'N/A') ?>
                            </div>
                            <div>
                                <strong>New Expiry:</strong><br>
                                <?= htmlspecialchars($row['contract_expiry'] ?? 'N/A') ?>
                            </div>
                            <div>
                                <strong>Previous Start:</strong><br>
                                <?= htmlspecialchars($row['previous_contract_start'] ?? 'N/A') ?>
                            </div>
                            <div>
                                <strong>Previous Expiry:</strong><br>
                                <?= htmlspecialchars($row['previous_contract_expiry'] ?? 'N/A') ?>
                            </div>
                        </div>
                        
                        <?php if (!empty($row['renewal_remarks'])): ?>
                            <div class="mt-3 p-3 bg-gray-50 rounded-lg text-sm">
                                <strong>Renewal Remarks:</strong> <?= nl2br(htmlspecialchars($row['renewal_remarks'])) ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4 flex gap-3">
                            <form method="POST" class="inline" onsubmit="return confirm('Approve this renewal request?')">
                                <input type="hidden" name="property_id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="action" value="approve">
                                <input type="text" name="admin_remarks" placeholder="Approval notes (optional)" class="text-sm px-3 py-1 border rounded">
                                <button type="submit" class="bg-green-600 text-white px-4 py-1 rounded-lg text-sm hover:bg-green-700">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                            
                            <form method="POST" class="inline" onsubmit="return confirm('Reject this renewal request? The contract will revert to previous dates.')">
                                <input type="hidden" name="property_id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="action" value="reject">
                                <input type="text" name="admin_remarks" placeholder="Rejection reason (optional)" class="text-sm px-3 py-1 border rounded">
                                <button type="submit" class="bg-red-600 text-white px-4 py-1 rounded-lg text-sm hover:bg-red-700">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>