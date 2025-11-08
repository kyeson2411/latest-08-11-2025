<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

$stmt = $db->query("SELECT ep.*, u.email FROM employer_profiles ep JOIN users u ON ep.user_id = u.id WHERE ep.user_id = ?", [$user_id]);
$profile = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/employer_nav.php'; ?>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Company Profile</h1>
                <p class="text-gray-600">Manage your company information</p>
            </div>
            <div class="bg-white rounded-xl shadow-md p-8">
                <div class="flex items-center justify-between mb-6 pb-6 border-b">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($profile['company_name'] ?: 'Company Name'); ?></h2>
                        <p class="text-gray-600"><?php echo htmlspecialchars($profile['email']); ?></p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-industry text-indigo-600"></i> Industry</h3>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profile['industry'] ?: 'Not provided'); ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-users text-indigo-600"></i> Company Size</h3>
                        <p class="text-gray-800"><?php echo $profile['company_size'] ? $profile['company_size'] . ' employees' : 'Not provided'; ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-map-marker-alt text-indigo-600"></i> Location</h3>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profile['location'] ?: 'Not provided'); ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-globe text-indigo-600"></i> Website</h3>
                        <p class="text-gray-800"><?php echo $profile['company_website'] ? '<a href="' . htmlspecialchars($profile['company_website']) . '" target="_blank" class="text-indigo-600 hover:underline">' . htmlspecialchars($profile['company_website']) . '</a>' : 'Not provided'; ?></p>
                    </div>
                </div>
                <?php if ($profile['company_description']): ?>
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-building text-indigo-600"></i> About Company</h3>
                        <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($profile['company_description'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
