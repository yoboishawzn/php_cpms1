<?php
include 'config.php';

// Check if viewing a single property or all properties
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // VIEW SINGLE PROPERTY DETAILS
    $stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $property = $result->fetch_assoc();
    $stmt->close();

    if (!$property) {
        header('Location: view_entries.php?error=Property not found');
        exit;
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Property Details - <?= htmlspecialchars($property['property_id']) ?></title>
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
    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-4">
            <a href="view_entries.php" class="inline-flex items-center gap-2 text-primary font-medium hover:underline">
                <i class="fas fa-arrow-left"></i> Back to Properties
            </a>
            
            <?php 
            $today = date('Y-m-d');
            $expiry = $property['contract_expiry'] ?? null;
            $days_left = 0;
            if ($expiry) {
                $days_left = (strtotime($expiry) - strtotime($today)) / (60 * 60 * 24);
            }
            $contract_status = $property['contract_status'] ?? 'Active';
            
            if (($days_left <= 30 && $days_left > 0) || $contract_status == 'Expired'): 
            ?>
                <a href="renew_contract.php?id=<?= $id ?>" class="bg-accent text-white px-4 py-2 rounded-lg text-sm hover:bg-accent/90 transition-all">
                    <i class="fas fa-sync-alt"></i> Renew Contract
                </a>
            <?php endif; ?>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="bg-primary text-white px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-xl font-bold"><?= htmlspecialchars($property['property_id']) ?> - <?= htmlspecialchars($property['building_name']) ?> Unit <?= htmlspecialchars($property['unit_number']) ?></h1>
                        <p class="text-sm opacity-90 mt-1">Added on: <?= date('F d, Y', strtotime($property['created_at'] ?? $property['id'])) ?></p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-medium 
                        <?= $contract_status == 'Active' ? 'bg-green-500' : 
                           ($contract_status == 'Pending Renewal' ? 'bg-yellow-500' : 
                           ($contract_status == 'Renewed' ? 'bg-blue-500' : 'bg-red-500')) ?>">
                        <?= htmlspecialchars($contract_status) ?>
                    </span>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-primary mb-3"><i class="fas fa-building"></i> Property Details</h3>
                        <p><strong>Floor Area:</strong> <?= htmlspecialchars($property['floor_area'] ?? 'N/A') ?> sqm</p>
                        <p><strong>Finishing:</strong> <?= htmlspecialchars($property['finishing'] ?? 'N/A') ?></p>
                        <p><strong>Bedrooms:</strong> <?= htmlspecialchars($property['bedrooms'] ?? 'N/A') ?></p>
                        <p><strong>Toilet & Bath:</strong> <?= htmlspecialchars($property['toilet_bath'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-primary mb-3"><i class="fas fa-user"></i> Owner Information</h3>
                        <p><strong>Name:</strong> <?= htmlspecialchars($property['owner_name'] ?? 'N/A') ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($property['owner_email'] ?? 'N/A') ?></p>
                        <p><strong>Mobile:</strong> <?= htmlspecialchars($property['owner_mobile'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-primary mb-3"><i class="fas fa-user-tie"></i> Agent Information</h3>
                        <p><strong>Name:</strong> <?= htmlspecialchars($property['agent_name'] ?? 'N/A') ?></p>
                        <p><strong>Contact:</strong> <?= htmlspecialchars($property['agent_contact'] ?? 'N/A') ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($property['agent_email'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-primary mb-3"><i class="fas fa-gavel"></i> SPA & CPMS</h3>
                        <p><strong>SPA Name:</strong> <?= htmlspecialchars($property['spa_name'] ?? 'N/A') ?></p>
                        <p><strong>SPA Contact:</strong> <?= htmlspecialchars($property['spa_contact'] ?? 'N/A') ?></p>
                        <p><strong>SPA Email:</strong> <?= htmlspecialchars($property['spa_email'] ?? 'N/A') ?></p>
                        <p><strong>CPMS Officer:</strong> <?= htmlspecialchars($property['cpms_officer'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-primary mb-3"><i class="fas fa-bolt"></i> Utilities</h3>
                        <p><strong>Meralco Account:</strong> <?= htmlspecialchars($property['meralco'] ?? 'N/A') ?></p>
                        <p><strong>Internet Provider:</strong> <?= htmlspecialchars($property['internet_provider'] ?? 'N/A') ?></p>
                        <p><strong>Internet Account:</strong> <?= htmlspecialchars($property['internet_acc_num'] ?? 'N/A') ?></p>
                        <p><strong>Internet Plan:</strong> <?= htmlspecialchars($property['internet_plan'] ?? 'N/A') ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-primary mb-3"><i class="fas fa-file-contract"></i> Contract Details</h3>
                        <p><strong>Management Type:</strong> <?= htmlspecialchars($property['management_type'] ?? 'N/A') ?></p>
                        <p><strong>Project Type:</strong> <?= htmlspecialchars($property['project_type'] ?? 'N/A') ?></p>
                        <p><strong>Contract Start:</strong> <?= htmlspecialchars($property['contract_start'] ?? 'N/A') ?></p>
                        <p><strong>Contract Expiry:</strong> <?= htmlspecialchars($property['contract_expiry'] ?? 'N/A') ?></p>
                        <?php if (!empty($property['renewal_count']) && $property['renewal_count'] > 0): ?>
                            <p><strong>Renewal Count:</strong> <?= $property['renewal_count'] ?></p>
                        <?php endif; ?>
                        <?php if ($days_left > 0 && $days_left <= 30): ?>
                            <p class="text-yellow-600"><strong>⚠️ Expires in:</strong> <?= round($days_left) ?> days</p>
                        <?php elseif ($days_left <= 0 && $expiry): ?>
                            <p class="text-red-600"><strong>❌ Contract Expired</strong></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($property['remarks'])): ?>
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-primary mb-2"><i class="fas fa-pen"></i> Remarks</h3>
                    <p><?= nl2br(htmlspecialchars($property['remarks'])) ?></p>
                </div>
                <?php endif; ?>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="edit_property.php?id=<?= $id ?>" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary/90 transition-all">
                        <i class="fas fa-edit"></i> Edit Property
                    </a>
                    <a href="confirm_delete.php?id=<?= $id ?>" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 transition-all" 
                       onclick="return confirm('Are you sure you want to delete this property?')">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
    </body>
    </html>
    <?php
} else {
    // VIEW ALL PROPERTIES (LISTING PAGE)
    $result = $conn->query("SELECT * FROM properties ORDER BY id DESC");
    $pending_count = $conn->query("SELECT COUNT(*) as count FROM properties WHERE contract_status = 'Pending Renewal'")->fetch_assoc()['count'];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Properties List | Citispace CPMS</title>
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
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-primary">Property Management</h1>
                <p class="text-gray-600 text-sm">Manage all properties</p>
            </div>
            <div class="flex gap-3">
                <a href="property_form.php" class="bg-accent text-white px-4 py-2 rounded-lg text-sm hover:bg-accent/90 transition-all">
                    <i class="fas fa-plus"></i> Add New Property
                </a>
                <a href="index.php" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary/90 transition-all">
                    <i class="fas fa-home"></i> Home
                </a>
            </div>
        </div>

        <?php if ($pending_count > 0): ?>
            <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i class="fas fa-bell text-yellow-600"></i>
                    <span class="text-yellow-700 font-medium"><?= $pending_count ?> pending renewal request(s)</span>
                </div>
                <a href="admin_approve_renewal.php" class="bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-700">
                    Review Requests →
                </a>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Property ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Building</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit No.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contract Expiry</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if ($result->num_rows == 0): ?>
                            <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No properties found. <a href="property_form.php" class="text-accent hover:underline">Add your first property</a></td></tr>
                        <?php else: ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-primary"><?= htmlspecialchars($row['property_id']) ?></td>
                                    <td class="px-6 py-4 text-sm"><?= htmlspecialchars($row['building_name']) ?></td>
                                    <td class="px-6 py-4 text-sm"><?= htmlspecialchars($row['unit_number']) ?></td>
                                    <td class="px-6 py-4 text-sm"><?= htmlspecialchars($row['owner_name'] ?? 'N/A') ?></td>
                                    <td class="px-6 py-4 text-sm"><?= htmlspecialchars($row['contract_expiry'] ?? 'N/A') ?></td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            <?= ($row['contract_status'] ?? 'Active') == 'Active' ? 'bg-green-100 text-green-800' : 
                                               (($row['contract_status'] ?? 'Active') == 'Pending Renewal' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                                            <?= htmlspecialchars($row['contract_status'] ?? 'Active') ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="view_entries.php?id=<?= $row['id'] ?>" class="text-primary hover:text-primary/80 mr-3"><i class="fas fa-eye"></i> View</a>
                                        <a href="edit_property.php?id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="confirm_delete.php?id=<?= $row['id'] ?>" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i> Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <footer class="mt-12 py-6 border-t border-gray-200 text-center text-gray-500 text-sm">© 2026 Citispace Properties | CPMS</footer>
    </body>
    </html>
    <?php
}
?>