<?php
/**
 * Student Dashboard
 */
$pageTitle = 'Dashboard';
include VIEWS_PATH . 'layouts/header.php';

// Get user and student data
$user = Auth::user();
$studentModel = new Student();
$dashboardData = $studentModel->getDashboardData($user['id']);
$student = $dashboardData['student'];
$courses = $dashboardData['courses'];
$fees = $dashboardData['fees'];
?>

<div class="py-5">
    <h1 class="mb-4">Welcome, <?php echo htmlspecialchars($user['firstName']); ?>!</h1>
    
    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Current GPA</h6>
                    <h3 class="card-text"><?php echo number_format($student['gpa'], 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">CGPA</h6>
                    <h3 class="card-text"><?php echo number_format($student['cgpa'], 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Credits</h6>
                    <h3 class="card-text"><?php echo $student['total_credits']; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Outstanding Fees</h6>
                    <h3 class="card-text">GHS <?php 
                        $totalOutstanding = array_sum(array_column($fees, 'amount_outstanding'));
                        echo number_format($totalOutstanding, 2);
                    ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Academic Information -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Academic Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Programme:</strong> <?php echo htmlspecialchars($student['programme_name']); ?></p>
                    <p><strong>Department:</strong> <?php echo htmlspecialchars($student['department_name']); ?></p>
                    <p><strong>Matriculation:</strong> <?php echo htmlspecialchars($student['matriculation_number']); ?></p>
                    <p><strong>Year of Study:</strong> Year <?php echo $student['year_of_study']; ?></p>
                    <p><strong>Current Semester:</strong> Semester <?php echo $student['semester']; ?></p>
                    <p><strong>Status:</strong> <span class="badge bg-success"><?php echo ucfirst($student['status']); ?></span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Registered Courses</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($courses)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach (array_slice($courses, 0, 5) as $course): ?>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><?php echo htmlspecialchars($course['code'] . ': ' . $course['title']); ?></span>
                                    <span class="badge bg-primary"><?php echo $course['credits']; ?> cr</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if (count($courses) > 5): ?>
                            <p class="mt-2 text-muted">+ <?php echo count($courses) - 5; ?> more courses</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted">No courses registered yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Links -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="<?php echo APP_URL; ?>/student/courses" class="btn btn-outline-primary me-2">
                        <i class="fas fa-plus"></i> Register Courses
                    </a>
                    <a href="<?php echo APP_URL; ?>/student/assignments" class="btn btn-outline-primary me-2">
                        <i class="fas fa-tasks"></i> View Assignments
                    </a>
                    <a href="<?php echo APP_URL; ?>/student/results" class="btn btn-outline-primary me-2">
                        <i class="fas fa-chart-bar"></i> View Results
                    </a>
                    <a href="<?php echo APP_URL; ?>/student/fees" class="btn btn-outline-primary">
                        <i class="fas fa-money-bill"></i> Pay Fees
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include VIEWS_PATH . 'layouts/footer.php'; ?>
