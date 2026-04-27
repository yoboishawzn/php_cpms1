<?php
include 'config.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_entries.php?error=No property ID provided");
    exit;
}

$id = intval($_GET['id']);

// Get existing data using prepared statement
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: view_entries.php?error=Property not found");
    exit;
}
$row = $result->fetch_assoc();
$stmt->close();

$update_success = false;
$update_error = '';

// HANDLE UPDATE SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate inputs
    $property_id        = $conn->real_escape_string($_POST['property_id']);
    $building_name      = $conn->real_escape_string($_POST['building_name']);
    $unit_number        = $conn->real_escape_string($_POST['unit_number']);
    $floor_area         = $conn->real_escape_string($_POST['floor_area']);
    $finishing          = $conn->real_escape_string($_POST['finishing']);
    $bedrooms           = intval($_POST['bedrooms']);
    $toilet_bath        = intval($_POST['toilet_bath']);
    $owner_name         = $conn->real_escape_string($_POST['owner_name']);
    $owner_email        = $conn->real_escape_string($_POST['owner_email']);
    $owner_mobile       = $conn->real_escape_string($_POST['owner_mobile']);
    $agent_name         = $conn->real_escape_string($_POST['agent_name']);
    $agent_contact      = $conn->real_escape_string($_POST['agent_contact']);
    $agent_email        = $conn->real_escape_string($_POST['agent_email']);
    $spa_name           = $conn->real_escape_string($_POST['spa_name']);
    $spa_contact        = $conn->real_escape_string($_POST['spa_contact']);
    $spa_email          = $conn->real_escape_string($_POST['spa_email']);
    $cpms_officer       = $conn->real_escape_string($_POST['cpms_officer']);
    $meralco            = $conn->real_escape_string($_POST['meralco']);
    $internet_provider  = $conn->real_escape_string($_POST['internet_provider']);
    $internet_acc_num   = $conn->real_escape_string($_POST['internet_acc_num']);
    $internet_plan      = $conn->real_escape_string($_POST['internet_plan']);
    $management_type    = $conn->real_escape_string($_POST['management_type']);
    $contract_start     = $conn->real_escape_string($_POST['contract_start']);
    $contract_expiry    = $conn->real_escape_string($_POST['contract_expiry']);
    $project_type       = $conn->real_escape_string($_POST['project_type']);
    $remarks            = $conn->real_escape_string($_POST['remarks']);

    // Update using prepared statement
    $update_stmt = $conn->prepare("UPDATE properties SET
        property_id = ?,
        building_name = ?,
        unit_number = ?,
        floor_area = ?,
        finishing = ?,
        bedrooms = ?,
        toilet_bath = ?,
        owner_name = ?,
        owner_email = ?,
        owner_mobile = ?,
        agent_name = ?,
        agent_contact = ?,
        agent_email = ?,
        spa_name = ?,
        spa_contact = ?,
        spa_email = ?,
        cpms_officer = ?,
        meralco = ?,
        internet_provider = ?,
        internet_acc_num = ?,
        internet_plan = ?,
        management_type = ?,
        contract_start = ?,
        contract_expiry = ?,
        project_type = ?,
        remarks = ?
        WHERE id = ?");

    $update_stmt->bind_param(
        "sssssiiisssssssssssssssssi",
        $property_id, $building_name, $unit_number, $floor_area, $finishing,
        $bedrooms, $toilet_bath, $owner_name, $owner_email, $owner_mobile,
        $agent_name, $agent_contact, $agent_email, $spa_name, $spa_contact,
        $spa_email, $cpms_officer, $meralco, $internet_provider, $internet_acc_num,
        $internet_plan, $management_type, $contract_start, $contract_expiry,
        $project_type, $remarks, $id
    );

    if ($update_stmt->execute()) {
        $update_success = true;
        // Refresh the data
        $refresh_stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
        $refresh_stmt->bind_param("i", $id);
        $refresh_stmt->execute();
        $row = $refresh_stmt->get_result()->fetch_assoc();
        $refresh_stmt->close();
    } else {
        $update_error = "Error updating property: " . $conn->error;
    }
    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property | Citispace CPMS</title>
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
    <style type="text/tailwindcss">
        @layer utilities {
            .input-box { @apply w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all; }
            .btn-primary { @apply bg-accent text-white font-medium px-6 py-3 rounded-lg hover:bg-accent/90 transition-all shadow; }
            .btn-secondary { @apply bg-gray-300 text-gray-700 font-medium px-6 py-3 rounded-lg hover:bg-gray-400 transition-all; }
            .card { @apply bg-white rounded-2xl shadow-sm p-6 border border-gray-100; }
            .section-title { @apply text-lg font-semibold text-primary mb-4 border-b border-gray-200 pb-2; }
        }
    </style>
</head>
<body class="bg-gray-50 font-inter text-gray-800">
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-4">
        <a href="view_entries.php" class="inline-flex items-center gap-2 text-primary font-medium hover:underline">
            <i class="fas fa-arrow-left"></i> Back to Properties
        </a>
        <div class="flex gap-2">
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">
                <i class="fas fa-edit"></i> Edit Mode
            </span>
        </div>
    </div>

    <div class="text-center mb-6">
        <h1 class="text-xl md:text-2xl font-bold text-primary">EDIT PROPERTY</h1>
        <p class="text-gray-600 text-sm">Update property information for <?= htmlspecialchars($row['property_id']) ?></p>
    </div>

    <?php if ($update_success): ?>
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <span>Property updated successfully!</span>
            </div>
            <a href="view_entries.php" class="text-green-700 hover:underline text-sm">View Properties →</a>
        </div>
    <?php endif; ?>

    <?php if ($update_error): ?>
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= htmlspecialchars($update_error) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6" onsubmit="return confirm('Save changes to this property?')">
        <!-- PROPERTY DETAILS -->
        <div class="card">
            <h2 class="section-title"><i class="fas fa-building mr-2"></i> Property Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Property ID</label>
                    <input type="text" value="<?= htmlspecialchars($row['property_id']) ?>" class="input-box bg-gray-100" readonly name="property_id">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Building *</label>
                    <select name="building_name" class="input-box" required>
                        <option value="Ridgewood" <?= $row['building_name'] == 'Ridgewood' ? 'selected' : '' ?>>Ridgewood</option>
                        <option value="Azure" <?= $row['building_name'] == 'Azure' ? 'selected' : '' ?>>Azure</option>
                        <option value="Light Residence" <?= $row['building_name'] == 'Light Residence' ? 'selected' : '' ?>>Light Residence</option>
                        <option value="Fame Residence" <?= $row['building_name'] == 'Fame Residence' ? 'selected' : '' ?>>Fame Residence</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit No. *</label>
                    <input type="text" name="unit_number" class="input-box" value="<?= htmlspecialchars($row['unit_number']) ?>" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Floor Area (sqm)</label>
                    <input type="text" name="floor_area" class="input-box" value="<?= htmlspecialchars($row['floor_area']) ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Finishing</label>
                    <select name="finishing" class="input-box">
                        <option value="Bare" <?= $row['finishing'] == 'Bare' ? 'selected' : '' ?>>Bare</option>
                        <option value="Semi-furnished" <?= $row['finishing'] == 'Semi-furnished' ? 'selected' : '' ?>>Semi-furnished</option>
                        <option value="Furnished" <?= $row['finishing'] == 'Furnished' ? 'selected' : '' ?>>Furnished</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bedrooms</label>
                    <input type="number" name="bedrooms" class="input-box" value="<?= $row['bedrooms'] ?>" min="0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Toilet & Bath</label>
                    <input type="number" name="toilet_bath" class="input-box" value="<?= $row['toilet_bath'] ?>" min="0">
                </div>
            </div>
        </div>

        <!-- CONTACT DETAILS -->
        <div class="card">
            <h2 class="section-title"><i class="fas fa-address-card mr-2"></i> Contact Details</h2>
            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Owner Name</label>
                        <input type="text" name="owner_name" class="input-box mt-1" value="<?= htmlspecialchars($row['owner_name']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Owner Email</label>
                        <input type="email" name="owner_email" class="input-box mt-1" value="<?= htmlspecialchars($row['owner_email']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Owner Mobile</label>
                        <input type="text" name="owner_mobile" class="input-box mt-1" value="<?= htmlspecialchars($row['owner_mobile']) ?>">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Agent Name</label>
                        <input type="text" name="agent_name" class="input-box mt-1" value="<?= htmlspecialchars($row['agent_name']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Agent Contact</label>
                        <input type="text" name="agent_contact" class="input-box mt-1" value="<?= htmlspecialchars($row['agent_contact']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Agent Email</label>
                        <input type="email" name="agent_email" class="input-box mt-1" value="<?= htmlspecialchars($row['agent_email']) ?>">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">SPA Name</label>
                        <input type="text" name="spa_name" class="input-box mt-1" value="<?= htmlspecialchars($row['spa_name']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">SPA Contact</label>
                        <input type="text" name="spa_contact" class="input-box mt-1" value="<?= htmlspecialchars($row['spa_contact']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">SPA Email</label>
                        <input type="email" name="spa_email" class="input-box mt-1" value="<?= htmlspecialchars($row['spa_email']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">CPMS Officer</label>
                        <input type="text" name="cpms_officer" class="input-box mt-1" value="<?= htmlspecialchars($row['cpms_officer']) ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- UTILITY + PROJECT -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="card">
                <h2 class="section-title"><i class="fas fa-bolt mr-2"></i> Utility Details</h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Meralco Acc No</label>
                        <input type="text" name="meralco" class="input-box mt-1" value="<?= htmlspecialchars($row['meralco']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Internet Provider</label>
                        <input type="text" name="internet_provider" class="input-box mt-1" value="<?= htmlspecialchars($row['internet_provider']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Internet Acc No</label>
                        <input type="text" name="internet_acc_num" class="input-box mt-1" value="<?= htmlspecialchars($row['internet_acc_num']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Internet Plan</label>
                        <input type="text" name="internet_plan" class="input-box mt-1" value="<?= htmlspecialchars($row['internet_plan']) ?>">
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="section-title"><i class="fas fa-file-contract mr-2"></i> Project Details</h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Management Type</label>
                        <select name="management_type" class="input-box mt-1">
                            <option value="Subleased" <?= $row['management_type'] == 'Subleased' ? 'selected' : '' ?>>Subleased</option>
                            <option value="Co-hosting" <?= $row['management_type'] == 'Co-hosting' ? 'selected' : '' ?>>Co-hosting</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Project Type</label>
                        <select name="project_type" class="input-box mt-1">
                            <option value="Dorm" <?= $row['project_type'] == 'Dorm' ? 'selected' : '' ?>>Dorm</option>
                            <option value="Condotel" <?= $row['project_type'] == 'Condotel' ? 'selected' : '' ?>>Condotel</option>
                            <option value="Long-term" <?= $row['project_type'] == 'Long-term' ? 'selected' : '' ?>>Long-term</option>
                            <option value="Others" <?= $row['project_type'] == 'Others' ? 'selected' : '' ?>>Others</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Contract Start Date</label>
                        <input type="date" name="contract_start" class="input-box mt-1" value="<?= htmlspecialchars($row['contract_start']) ?>">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Contract Expiry Date</label>
                        <input type="date" name="contract_expiry" class="input-box mt-1" value="<?= htmlspecialchars($row['contract_expiry']) ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- REMARKS -->
        <div class="card">
            <h2 class="section-title"><i class="fas fa-pen mr-2"></i> Remarks</h2>
            <textarea name="remarks" class="input-box h-24" placeholder="Additional remarks..."><?= htmlspecialchars($row['remarks']) ?></textarea>
        </div>

        <!-- BUTTONS -->
        <div class="flex justify-end gap-3">
            <a href="view_entries.php" class="btn-secondary">
                <i class="fas fa-times mr-2"></i> Cancel
            </a>
            <button type="submit" class="btn-primary">
                <i class="fas fa-save mr-2"></i> Update Property
            </button>
        </div>
    </form>
</div>

<!-- FOOTER -->
<footer class="mt-12 py-6 border-t border-gray-200 text-center text-gray-500 text-sm">
    <p>© 2026 Citispace Properties | Edit Mode</p>
</footer>

<script>
    // Form validation before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        var building = document.querySelector('select[name="building_name"]').value;
        var unit = document.querySelector('input[name="unit_number"]').value;
        
        if (!building || !unit) {
            e.preventDefault();
            alert('Please fill in Building and Unit Number fields.');
        }
    });
</script>
</body>
</html>