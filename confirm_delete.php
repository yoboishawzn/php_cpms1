<?php
include 'config.php';

$message = '';
$message_type = '';
$property_to_delete = null;
$id = intval($_GET['id'] ?? 0);

// Handle POST request (actual deletion)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // Fetch property details before deletion for the message
    $stmt = $conn->prepare("SELECT property_id, building_name, unit_number FROM properties WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $property = $result->fetch_assoc();
        
        // Delete the property
        $delete_stmt = $conn->prepare("DELETE FROM properties WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        
        if ($delete_stmt->execute()) {
            $message = "Property " . $property['property_id'] . " - " . $property['building_name'] . " Unit " . $property['unit_number'] . " has been deleted successfully.";
            $message_type = "success";
        } else {
            $message = "Error deleting property: " . $conn->error;
            $message_type = "error";
        }
        $delete_stmt->close();
    } else {
        $message = "Property not found.";
        $message_type = "error";
    }
    $stmt->close();
    
    // Auto redirect after 2 seconds on success
    if ($message_type === 'success') {
        header("refresh:2;url=view_entries.php");
    }
} else {
    // GET request - show confirmation form
    if ($id <= 0) {
        header("Location: view_entries.php?error=Invalid property ID");
        exit;
    }
    
    // Fetch property details for confirmation
    $stmt = $conn->prepare("SELECT property_id, building_name, unit_number FROM properties WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        header("Location: view_entries.php?error=Property not found");
        exit;
    }
    
    $property_to_delete = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $message ? 'Delete Result' : 'Confirm Delete' ?> | Citispace CPMS</title>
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
<div class="max-w-md mx-auto px-4 py-12">
    
    <?php if ($message): ?>
        <!-- Result Message -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden text-center">
            <div class="p-6">
                <?php if ($message_type == 'success'): ?>
                    <i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i>
                    <div class="text-green-700 bg-green-50 p-3 rounded-lg mb-4">
                        <?= htmlspecialchars($message) ?>
                    </div>
                    <p class="text-gray-500 text-sm">Redirecting to properties list...</p>
                    <a href="view_entries.php" class="inline-block mt-4 text-primary hover:underline">Click here if not redirected</a>
                <?php else: ?>
                    <i class="fas fa-exclamation-circle text-red-500 text-5xl mb-3"></i>
                    <div class="text-red-700 bg-red-50 p-3 rounded-lg mb-4">
                        <?= htmlspecialchars($message) ?>
                    </div>
                    <a href="view_entries.php" class="inline-block bg-primary text-white px-6 py-2 rounded-lg hover:bg-primary/90">
                        Back to Properties
                    </a>
                <?php endif; ?>
            </div>
        </div>
    
    <?php elseif ($property_to_delete): ?>
        <!-- Confirmation Form -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="bg-red-600 text-white px-6 py-4">
                <h1 class="text-xl font-bold flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i> Confirm Deletion
                </h1>
            </div>
            
            <div class="p-6">
                <div class="text-center mb-6">
                    <i class="fas fa-building text-red-500 text-5xl mb-3"></i>
                    <h3 class="text-lg font-semibold text-gray-800">Are you sure?</h3>
                    <p class="text-gray-600 mt-2">
                        You are about to delete the following property:
                    </p>
                </div>
                
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <p class="font-medium text-red-800 text-center"><?= htmlspecialchars($property_to_delete['property_id']) ?></p>
                    <p class="text-sm text-red-700 text-center">
                        <?= htmlspecialchars($property_to_delete['building_name']) ?> - Unit <?= htmlspecialchars($property_to_delete['unit_number']) ?>
                    </p>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-yellow-800 flex items-start gap-2">
                        <i class="fas fa-info-circle mt-0.5"></i>
                        <span>This action <strong>cannot be undone</strong>. All data associated with this property will be permanently removed.</span>
                    </p>
                </div>
                
                <form method="POST" class="flex gap-3">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <a href="view_entries.php" class="flex-1 bg-gray-300 text-gray-700 font-medium px-4 py-2 rounded-lg hover:bg-gray-400 transition-all text-center">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </a>
                    <button type="submit" class="flex-1 bg-red-600 text-white font-medium px-4 py-2 rounded-lg hover:bg-red-700 transition-all text-center"
                            onclick="return confirm('Are you absolutely sure? This cannot be undone!')">
                        <i class="fas fa-trash mr-2"></i> Yes, Delete Permanently
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
    
</div>
</body>
</html>