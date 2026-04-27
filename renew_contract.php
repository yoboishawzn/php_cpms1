<?php
include 'config.php';

$id = $_GET['id'] ?? 0;
$result = $conn->query("SELECT * FROM properties WHERE id = $id");
$property = $result->fetch_assoc();

if (!$property) {
    header('Location: view_entries.php');
    exit;
}

$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_contract_start = $_POST['contract_start'];
    $new_contract_expiry = $_POST['contract_expiry'];
    $renewal_remarks = $_POST['renewal_remarks'];
    $renewal_count = ($property['renewal_count'] ?? 0) + 1;
    
    // Store previous contract dates before updating
    $previous_start = $property['contract_start'];
    $previous_expiry = $property['contract_expiry'];
    
    $sql = "UPDATE properties SET 
        contract_start = '$new_contract_start',
        contract_expiry = '$new_contract_expiry',
        contract_status = 'Pending Renewal',
        renewal_count = $renewal_count,
        previous_contract_start = '$previous_start',
        previous_contract_expiry = '$previous_expiry',
        renewal_request_date = CURDATE(),
        renewal_remarks = '$renewal_remarks'
        WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $success = true;
        // Refresh property data
        $result = $conn->query("SELECT * FROM properties WHERE id = $id");
        $property = $result->fetch_assoc();
        echo "<script>alert('✅ Renewal request submitted successfully! Waiting for admin approval.'); window.location.href='view_entries.php';</script>";
    } else {
        echo "<script>alert('❌ Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renew Contract - <?= $property['property_id'] ?></title>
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
<div class="max-w-3xl mx-auto px-4 py-8">
    <a href="view_entries.php" class="text-primary font-medium mb-4 inline-block">← Back to Properties</a>
    
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="bg-primary text-white px-6 py-4">
            <h1 class="text-xl font-bold">Renew Contract</h1>
            <p class="text-sm opacity-90"><?= $property['property_id'] ?> - <?= $property['building_name'] ?> Unit <?= $property['unit_number'] ?></p>
        </div>
        
        <div class="p-6">
            <!-- Current Contract Info -->
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <h3 class="font-semibold text-primary mb-2">Current Contract Details</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><strong>Contract Start:</strong> <?= $property['contract_start'] ?></div>
                    <div><strong>Contract Expiry:</strong> <?= $property['contract_expiry'] ?></div>
                    <div><strong>Renewal Count:</strong> <?= $property['renewal_count'] ?? 0 ?></div>
                    <div><strong>Status:</strong> 
                        <span class="px-2 py-1 rounded-full text-xs 
                            <?= ($property['contract_status'] ?? 'Active') == 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $property['contract_status'] ?? 'Active' ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Renewal Form -->
            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Contract Start Date *</label>
                    <input type="date" name="contract_start" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" 
                           value="<?= date('Y-m-d', strtotime($property['contract_expiry'] . ' +1 day')) ?>" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Contract Expiry Date *</label>
                    <input type="date" name="contract_expiry" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Renewal Remarks</label>
                    <textarea name="renewal_remarks" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" 
                              placeholder="Any notes about this renewal..."></textarea>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle"></i> 
                        Note: This renewal request will be sent to the admin for approval. The contract will be updated once approved.
                    </p>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="bg-accent text-white font-medium px-6 py-2 rounded-lg hover:bg-accent/90 transition-all">
                        Submit Renewal Request
                    </button>
                    <a href="view_entries.php" class="bg-gray-300 text-gray-700 font-medium px-6 py-2 rounded-lg hover:bg-gray-400 transition-all">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>