<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

// Get employer profile
$stmt = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$job_filter = $_GET['job'] ?? '';

// Build query
$where = "j.employer_id = ?";
$params = [$profile['id']];

if ($status_filter) {
    $where .= " AND a.status = ?";
    $params[] = $status_filter;
}

if ($job_filter) {
    $where .= " AND a.job_id = ?";
    $params[] = $job_filter;
}

// Get applications
$applications_query = "
    SELECT a.*, 
           j.title as job_title,
           ap.first_name, ap.last_name, ap.phone, ap.location as applicant_location,
           ap.experience_level, ap.bio, ap.resume_path as profile_resume,
           u.email as user_email
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    JOIN users u ON ap.user_id = u.id
    WHERE $where
    ORDER BY a.applied_at DESC
";
$applications = $db->query($applications_query, $params)->fetchAll();

// Get jobs for filter
$jobs = $db->query("SELECT id, title FROM jobs WHERE employer_id = ? ORDER BY created_at DESC", [$profile['id']])->fetchAll();

// Count by status
$status_counts = [
    'all' => count($applications),
    'pending' => 0,
    'reviewed' => 0,
    'shortlisted' => 0,
    'interview' => 0,
    'accepted' => 0,
    'rejected' => 0
];

foreach ($applications as $app) {
    $status_counts[$app['status']]++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/employer_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Applications</h1>
            <p class="text-gray-600">Review and manage candidate applications</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex flex-col lg:flex-row gap-4 mb-4">
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Filter by Job</label>
                    <select onchange="window.location.href='?job=' + this.value + '<?php echo $status_filter ? '&status=' . $status_filter : ''; ?>'"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">All Jobs</option>
                        <?php foreach ($jobs as $job): ?>
                            <option value="<?php echo $job['id']; ?>" <?php echo $job_filter == $job['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($job['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="?<?php echo $job_filter ? 'job=' . $job_filter : ''; ?>" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo !$status_filter ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    All (<?php echo $status_counts['all']; ?>)
                </a>
                <a href="?status=pending<?php echo $job_filter ? '&job=' . $job_filter : ''; ?>" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Pending (<?php echo $status_counts['pending']; ?>)
                </a>
                <a href="?status=reviewed<?php echo $job_filter ? '&job=' . $job_filter : ''; ?>" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'reviewed' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Reviewed (<?php echo $status_counts['reviewed']; ?>)
                </a>
                <a href="?status=shortlisted<?php echo $job_filter ? '&job=' . $job_filter : ''; ?>" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'shortlisted' ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Shortlisted (<?php echo $status_counts['shortlisted']; ?>)
                </a>
                <a href="?status=interview<?php echo $job_filter ? '&job=' . $job_filter : ''; ?>" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'interview' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Interview (<?php echo $status_counts['interview']; ?>)
                </a>
                <a href="?status=accepted<?php echo $job_filter ? '&job=' . $job_filter : ''; ?>" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'accepted' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Accepted (<?php echo $status_counts['accepted']; ?>)
                </a>
                <a href="?status=rejected<?php echo $job_filter ? '&job=' . $job_filter : ''; ?>" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'rejected' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Rejected (<?php echo $status_counts['rejected']; ?>)
                </a>
            </div>
        </div>

        <!-- Applications List -->
        <?php if (empty($applications)): ?>
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No applications found</h3>
                <p class="text-gray-600">Applications will appear here when candidates apply to your jobs</p>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($applications as $app): ?>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <span class="text-2xl font-bold text-indigo-600">
                                        <?php echo strtoupper(substr($app['first_name'], 0, 1) . substr($app['last_name'], 0, 1)); ?>
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-800 mb-1">
                                        <?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?>
                                    </h3>
                                    <p class="text-indigo-600 font-semibold mb-2">
                                        Applied for: <?php echo htmlspecialchars($app['job_title']); ?>
                                    </p>
                                    <div class="flex flex-wrap gap-3 text-sm text-gray-600 mb-2">
                                        <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($app['user_email']); ?></span>
                                        <?php if ($app['phone']): ?>
                                            <span><i class="fas fa-phone"></i> <?php echo htmlspecialchars($app['phone']); ?></span>
                                        <?php endif; ?>
                                        <?php if ($app['applicant_location']): ?>
                                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($app['applicant_location']); ?></span>
                                        <?php endif; ?>
                                        <span><i class="fas fa-signal"></i> <?php echo ucfirst($app['experience_level']); ?> Level</span>
                                    </div>
                                    <p class="text-xs text-gray-500">Applied <?php echo timeAgo($app['applied_at']); ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-4 py-2 rounded-full font-semibold text-sm <?php
                                    echo $app['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                                        ($app['status'] === 'reviewed' ? 'bg-blue-100 text-blue-700' :
                                        ($app['status'] === 'shortlisted' ? 'bg-indigo-100 text-indigo-700' :
                                        ($app['status'] === 'interview' ? 'bg-purple-100 text-purple-700' :
                                        ($app['status'] === 'accepted' ? 'bg-green-100 text-green-700' :
                                        ($app['status'] === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')))));
                                ?>">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </div>
                        </div>

                        <?php if ($app['bio']): ?>
                            <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                <p class="text-sm font-semibold text-gray-700 mb-2">About:</p>
                                <p class="text-sm text-gray-600"><?php echo nl2br(htmlspecialchars($app['bio'])); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($app['cover_letter']): ?>
                            <div class="mb-4 p-4 bg-blue-50 rounded-lg">
                                <p class="text-sm font-semibold text-blue-800 mb-2">Cover Letter:</p>
                                <p class="text-sm text-blue-700"><?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="flex flex-wrap gap-3 mt-4">
                            <?php if ($app['resume_path']): ?>
                                <a href="<?php echo BASE_URL; ?>/uploads/<?php echo $app['resume_path']; ?>" 
                                   target="_blank"
                                   class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-file-pdf"></i> View Resume
                                </a>
                            <?php elseif ($app['profile_resume']): ?>
                                <a href="<?php echo BASE_URL; ?>/uploads/<?php echo $app['profile_resume']; ?>" 
                                   target="_blank"
                                   class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-file-pdf"></i> View Resume
                                </a>
                            <?php endif; ?>
                            
                            <!-- Status Update Buttons - Logical Workflow -->
                            <?php if ($app['status'] === 'accepted' || $app['status'] === 'rejected'): ?>
                                <!-- Final states - no actions available -->
                                <div class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg">
                                    <i class="fas fa-lock"></i> Application <?php echo $app['status'] === 'accepted' ? 'Accepted' : 'Rejected'; ?> - No further actions
                                </div>
                            <?php else: ?>
                                <!-- Active states - show appropriate next steps -->
                                <?php if ($app['status'] === 'pending'): ?>
                                    <button onclick="updateStatus(<?php echo $app['id']; ?>, 'reviewed')"
                                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                        <i class="fas fa-eye"></i> Mark as Reviewed
                                    </button>
                                    <button onclick="updateStatus(<?php echo $app['id']; ?>, 'shortlisted')"
                                            class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                        <i class="fas fa-star"></i> Shortlist
                                    </button>
                                    <button onclick="updateStatus(<?php echo $app['id']; ?>, 'interview')"
                                            class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                        <i class="fas fa-calendar-check"></i> Invite to Interview
                                    </button>
                                <?php elseif ($app['status'] === 'reviewed'): ?>
                                    <button onclick="updateStatus(<?php echo $app['id']; ?>, 'shortlisted')"
                                            class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                        <i class="fas fa-star"></i> Shortlist
                                    </button>
                                    <button onclick="updateStatus(<?php echo $app['id']; ?>, 'interview')"
                                            class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                        <i class="fas fa-calendar-check"></i> Invite to Interview
                                    </button>
                                <?php elseif ($app['status'] === 'shortlisted'): ?>
                                    <button onclick="updateStatus(<?php echo $app['id']; ?>, 'interview')"
                                            class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                        <i class="fas fa-calendar-check"></i> Invite to Interview
                                    </button>
                                <?php elseif ($app['status'] === 'interview'): ?>
                                    <button onclick="updateStatus(<?php echo $app['id']; ?>, 'accepted')"
                                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                        <i class="fas fa-check-circle"></i> Accept Application
                                    </button>
                                <?php endif; ?>
                                
                                <!-- Reject button - only for active applications -->
                                <button onclick="updateStatus(<?php echo $app['id']; ?>, 'rejected')"
                                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-times-circle"></i> Reject Application
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function updateStatus(applicationId, newStatus) {
            const statusNames = {
                'reviewed': 'Reviewed',
                'shortlisted': 'Shortlisted',
                'interview': 'Interview',
                'accepted': 'Accepted',
                'rejected': 'Rejected'
            };

            if (!confirm(`Update application status to "${statusNames[newStatus]}"?`)) return;

            fetch('<?php echo BASE_URL; ?>/api/update-application-status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    application_id: applicationId,
                    status: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to update status');
                }
            });
        }
    </script>
</body>
</html>
