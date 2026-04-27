<?php
include 'config.php';
$success = false;
$error_message = '';

// AUTO-GENERATE PROPERTY ID
function generatePropertyID($conn) {
    $query = "SELECT property_id FROM properties ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result->num_rows == 0) {
        return "CPMS_A001";
    }
    
    $row = $result->fetch_assoc();
    $lastID = $row['property_id'];
    
    // Handle different ID formats
    if (preg_match('/CPMS_([A-Z])(\d+)/', $lastID, $match)) {
        $letter = $match[1];
        $number = intval($match[2]);
        
        if ($number < 999) {
            $newNumber = str_pad($number + 1, 3, '0', STR_PAD_LEFT);
            return "CPMS_{$letter}{$newNumber}";
        } else {
            $newLetter = chr(ord($letter) + 1);
            return "CPMS_{$newLetter}001";
        }
    } else {
        return "CPMS_A001";
    }
}

$autoID = generatePropertyID($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];
    
    if (empty($_POST['building_name'])) {
        $errors[] = "Building name is required";
    }
    if (empty($_POST['unit_number'])) {
        $errors[] = "Unit number is required";
    }
    
    if (empty($errors)) {
        // Escape all inputs to prevent SQL injection
        $property_id        = $conn->real_escape_string($_POST['property_id']);
        $building_name      = $conn->real_escape_string($_POST['building_name']);
        $unit_number        = $conn->real_escape_string($_POST['unit_number']);
        $floor_area         = $conn->real_escape_string($_POST['floor_area']);
        $finishing          = $conn->real_escape_string($_POST['finishing']);
        $bedrooms           = !empty($_POST['bedrooms']) ? intval($_POST['bedrooms']) : 0;
        $toilet_bath        = !empty($_POST['toilet_bath']) ? intval($_POST['toilet_bath']) : 0;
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
        $contract_start     = !empty($_POST['contract_start']) ? $conn->real_escape_string($_POST['contract_start']) : null;
        $contract_expiry    = !empty($_POST['contract_expiry']) ? $conn->real_escape_string($_POST['contract_expiry']) : null;
        $project_type       = $conn->real_escape_string($_POST['project_type']);
        $remarks            = $conn->real_escape_string($_POST['remarks']);
        
        // Set default contract status
        $contract_status = 'Active';
        $renewal_count = 0;

        // Build the SQL query
        $sql = "INSERT INTO properties SET
            property_id = '$property_id',
            building_name = '$building_name',
            unit_number = '$unit_number',
            floor_area = " . ($floor_area ? "'$floor_area'" : "NULL") . ",
            finishing = " . ($finishing ? "'$finishing'" : "NULL") . ",
            bedrooms = $bedrooms,
            toilet_bath = $toilet_bath,
            owner_name = " . ($owner_name ? "'$owner_name'" : "NULL") . ",
            owner_email = " . ($owner_email ? "'$owner_email'" : "NULL") . ",
            owner_mobile = " . ($owner_mobile ? "'$owner_mobile'" : "NULL") . ",
            agent_name = " . ($agent_name ? "'$agent_name'" : "NULL") . ",
            agent_contact = " . ($agent_contact ? "'$agent_contact'" : "NULL") . ",
            agent_email = " . ($agent_email ? "'$agent_email'" : "NULL") . ",
            spa_name = " . ($spa_name ? "'$spa_name'" : "NULL") . ",
            spa_contact = " . ($spa_contact ? "'$spa_contact'" : "NULL") . ",
            spa_email = " . ($spa_email ? "'$spa_email'" : "NULL") . ",
            cpms_officer = " . ($cpms_officer ? "'$cpms_officer'" : "NULL") . ",
            meralco = " . ($meralco ? "'$meralco'" : "NULL") . ",
            internet_provider = " . ($internet_provider ? "'$internet_provider'" : "NULL") . ",
            internet_acc_num = " . ($internet_acc_num ? "'$internet_acc_num'" : "NULL") . ",
            internet_plan = " . ($internet_plan ? "'$internet_plan'" : "NULL") . ",
            management_type = " . ($management_type ? "'$management_type'" : "NULL") . ",
            contract_start = " . ($contract_start ? "'$contract_start'" : "NULL") . ",
            contract_expiry = " . ($contract_expiry ? "'$contract_expiry'" : "NULL") . ",
            project_type = " . ($project_type ? "'$project_type'" : "NULL") . ",
            remarks = " . ($remarks ? "'$remarks'" : "NULL") . ",
            contract_status = '$contract_status',
            renewal_count = $renewal_count,
            original_contract_start = " . ($contract_start ? "'$contract_start'" : "NULL") . ",
            original_contract_expiry = " . ($contract_expiry ? "'$contract_expiry'" : "NULL");

        if ($conn->query($sql) === TRUE) {
            $success = true;
            $autoID = generatePropertyID($conn);
            echo "<script>
                alert('✅ Property Saved Successfully!');
                window.location.href = 'view_entries.php';
            </script>";
            exit;
        } else {
            $error_message = "Error: " . $conn->error;
        }
    } else {
        $error_message = implode("\\n", $errors);
        echo "<script>alert('❌ Please fix the following errors:\\n" . $error_message . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citispace Properties - Admin Form</title>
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
            .input-box-error { @apply border-red-500 bg-red-50; }
            .btn-primary { @apply bg-accent text-white font-medium px-6 py-3 rounded-lg hover:bg-accent/90 transition-all shadow; }
            .btn-secondary { @apply bg-primary text-white font-medium px-6 py-3 rounded-lg hover:bg-primary/90 transition-all shadow; }
            .card { @apply bg-white rounded-2xl shadow-sm p-6 border border-gray-100; }
            .section-title { @apply text-lg font-semibold text-primary mb-4 border-b border-gray-200 pb-2; }
            .social-card { @apply bg-accent/10 border border-accent/20 rounded-2xl p-6; }
            .remark-card { @apply bg-primary/10 border border-primary/20 rounded-2xl p-6; }
        }
    </style>
</head>
<body class="bg-gray-50 font-inter text-gray-800">
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-4">
        <a href="index.php" class="inline-flex items-center gap-2 text-primary font-medium hover:underline">
            <i class="fas fa-arrow-left"></i> Back to Properties
        </a>
        <div class="flex gap-2">
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                <i class="fas fa-user-shield"></i> Admin Mode
            </span>
        </div>
    </div>
    
    <div class="text-center mb-6">
        <h1 class="text-xl md:text-2xl font-bold text-primary">CITISPACE PROPERTIES</h1>
        <p class="text-gray-600 text-sm">Property Information Form (Admin)</p>
    </div>

    <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
            <i class="fas fa-check-circle"></i> Property saved successfully!
        </div>
    <?php endif; ?>

    <?php if ($error_message && !$success): ?>
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6" id="propertyForm">
        <!-- PROPERTY DETAILS -->
        <div class="card">
            <h2 class="section-title"><i class="fas fa-building mr-2"></i> Property Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Property ID</label>
                    <input type="text" value="<?= $autoID ?>" class="input-box bg-gray-100" readonly name="property_id">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Building <span class="text-red-500">*</span></label>
                    <select name="building_name" class="input-box" id="building_name" required>
                        <option value="">Select Building</option>
                        <option>Ridgewood</option>
                        <option>Azure</option>
                        <option>Light Residence</option>
                        <option>Fame Residence</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit No. <span class="text-red-500">*</span></label>
                    <input type="text" name="unit_number" class="input-box" id="unit_number" required placeholder="e.g., T3-1517">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Floor Area (sqm)</label>
                    <input type="text" name="floor_area" class="input-box" placeholder="e.g., 33">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Finishing</label>
                    <select name="finishing" class="input-box">
                        <option value="">Select Finishing</option>
                        <option>Bare</option>
                        <option>Semi-furnished</option>
                        <option>Furnished</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bedrooms</label>
                    <input type="number" name="bedrooms" class="input-box" min="0" value="0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Toilet & Bath</label>
                    <input type="number" name="toilet_bath" class="input-box" min="0" value="0">
                </div>
            </div>
        </div>

        <!-- CONTACT DETAILS -->
        <div class="card">
            <h2 class="section-title"><i class="fas fa-address-card mr-2"></i> Contact Details</h2>
            <div class="space-y-4">
                <!-- Owner Row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Owner Name</label>
                        <input type="text" name="owner_name" class="input-box mt-1" placeholder="Full name">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Owner Email</label>
                        <input type="email" name="owner_email" class="input-box mt-1" placeholder="email@example.com">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Owner Mobile</label>
                        <input type="text" name="owner_mobile" class="input-box mt-1" placeholder="09xxxxxxxxx">
                    </div>
                </div>
                <!-- Agent Row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Agent Name</label>
                        <input type="text" name="agent_name" class="input-box mt-1" placeholder="Full name">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Agent Contact</label>
                        <input type="text" name="agent_contact" class="input-box mt-1" placeholder="09xxxxxxxxx">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Agent Email</label>
                        <input type="email" name="agent_email" class="input-box mt-1" placeholder="email@example.com">
                    </div>
                </div>
                <!-- SPA & CPMS Row -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">SPA Name</label>
                        <input type="text" name="spa_name" class="input-box mt-1" placeholder="Full name">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">SPA Contact</label>
                        <input type="text" name="spa_contact" class="input-box mt-1" placeholder="09xxxxxxxxx">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">SPA Email</label>
                        <input type="email" name="spa_email" class="input-box mt-1" placeholder="email@example.com">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">CPMS Officer</label>
                        <input type="text" name="cpms_officer" class="input-box mt-1" placeholder="Officer name">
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
                        <label class="text-sm font-medium text-gray-700">Meralco Account No</label>
                        <input type="text" name="meralco" class="input-box mt-1" placeholder="MER-XXXXXXXX">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Internet Provider</label>
                        <input type="text" name="internet_provider" class="input-box mt-1" placeholder="e.g., PLDT, Globe">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Internet Account No</label>
                        <input type="text" name="internet_acc_num" class="input-box mt-1" placeholder="Account number">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Internet Plan</label>
                        <input type="text" name="internet_plan" class="input-box mt-1" placeholder="e.g., Fiber 1699">
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="section-title"><i class="fas fa-file-contract mr-2"></i> Project Details</h2>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Management Type</label>
                        <select name="management_type" class="input-box mt-1">
                            <option value="">Select Type</option>
                            <option>Subleased</option>
                            <option>Co-hosting</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Project Type</label>
                        <select name="project_type" class="input-box mt-1">
                            <option value="">Select Type</option>
                            <option>Dorm</option>
                            <option>Condotel</option>
                            <option>Long-term</option>
                            <option>Others</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Contract Start Date</label>
                        <input type="date" name="contract_start" class="input-box mt-1">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Contract Expiry Date</label>
                        <input type="date" name="contract_expiry" class="input-box mt-1">
                    </div>
                </div>
            </div>
        </div>

        <!-- SOCIAL + REMARKS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- SOCIAL MEDIA -->
            <div class="social-card">
                <h3 class="text-accent font-semibold mb-4"><i class="fab fa-facebook mr-2"></i> Social Media</h3>
                <div class="space-y-2 text-sm">
                    <a href="https://facebook.com/CitispaceProperties" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                        <i class="fab fa-facebook text-blue-600"></i> Citispace Properties
                    </a>
                    <a href="https://facebook.com/CitispaceDorms" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                        <i class="fab fa-facebook text-blue-600"></i> Citispace Dorms
                    </a>
                    <a href="https://facebook.com/CitispaceRentals" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                        <i class="fab fa-facebook text-blue-600"></i> Citispace Rentals
                    </a>
                    <a href="https://facebook.com/CitispaceCareers" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                        <i class="fab fa-facebook text-blue-600"></i> Citispace Careers
                    </a>
                    <a href="https://tiktok.com/@CitispacePh" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                        <i class="fab fa-tiktok"></i> Citispace Ph
                    </a>
                    <a href="https://tiktok.com/@CitispaceDorms" target="_blank" class="flex items-center gap-2 hover:text-accent transition-colors">
                        <i class="fab fa-tiktok"></i> Citispace Dorms
                    </a>
                </div>
            </div>

            <!-- REMARKS -->
            <div class="remark-card">
                <h3 class="text-primary font-semibold mb-4"><i class="fas fa-pen mr-2"></i> Remarks</h3>
                <textarea name="remarks" class="input-box h-32" placeholder="Add any additional remarks or notes about this property..."></textarea>
            </div>
        </div>

        <!-- SAVE BUTTONS -->
        <div class="flex justify-end gap-3">
        <a href="view_entries.php" class="bg-gray-300 text-gray-700 font-medium px-6 py-3 rounded-lg hover:bg-gray-400 transition-all">
                Cancel
            </a>
            <button type="submit" class="btn-primary">
                <i class="fas fa-save mr-2"></i> Save Property
            </button>
        </div>
    </form>
</div>

<!-- FOOTER -->
<footer class="mt-12 py-6 border-t border-gray-200 text-center text-gray-500 text-sm">
    <p>© 2026 Citispace Properties | Admin Portal</p>
</footer>

<script>
    // Comprehensive form validation
    document.getElementById('propertyForm').addEventListener('submit', function(e) {
        let errors = [];
        let errorMessages = [];
        
        // Check Building
        const building = document.querySelector('select[name="building_name"]');
        if (!building.value || building.value === '') {
            errors.push('building');
            errorMessages.push('• Building name is required');
            building.classList.add('input-box-error');
        } else {
            building.classList.remove('input-box-error');
        }
        
        // Check Unit Number
        const unit = document.querySelector('input[name="unit_number"]');
        if (!unit.value.trim()) {
            errors.push('unit');
            errorMessages.push('• Unit number is required');
            unit.classList.add('input-box-error');
        } else {
            unit.classList.remove('input-box-error');
        }
        
        // Check Contract Dates (if one is filled, both should be)
        const contractStart = document.querySelector('input[name="contract_start"]');
        const contractExpiry = document.querySelector('input[name="contract_expiry"]');
        
        if (contractStart.value && !contractExpiry.value) {
            errorMessages.push('• Contract expiry date is required when start date is set');
            contractExpiry.classList.add('input-box-error');
        } else if (!contractStart.value && contractExpiry.value) {
            errorMessages.push('• Contract start date is required when expiry date is set');
            contractStart.classList.add('input-box-error');
        } else {
            contractStart.classList.remove('input-box-error');
            contractExpiry.classList.remove('input-box-error');
        }
        
        // Validate contract expiry is after start date
        if (contractStart.value && contractExpiry.value) {
            if (new Date(contractExpiry.value) <= new Date(contractStart.value)) {
                errorMessages.push('• Contract expiry date must be after start date');
                contractExpiry.classList.add('input-box-error');
            }
        }
        
        // If there are errors, prevent submission and show alert
        if (errorMessages.length > 0) {
            e.preventDefault();
            alert('❌ Please fix the following errors:\n\n' + errorMessages.join('\n'));
            return false;
        }
        
        // Confirm before saving
        return confirm('Save this property?');
    });
    
    // Remove error styling when user starts typing
    document.querySelectorAll('input, select').forEach(field => {
        field.addEventListener('input', function() {
            this.classList.remove('input-box-error');
        });
    });
</script>
</body>
</html>