<?php
// dashboard/user_dashboard.php
require_once '../includes/auth.php';
requireLogin();
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];

// Handle report submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_report'])) {
    $location = $_POST['location'];
    $issue_type = $_POST['issue_type'];
    $description = $_POST['description'];
    
    $image_path = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        if(!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_path = $target_dir . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }
    
    $stmt = $pdo->prepare("INSERT INTO reports (user_id, location, issue_type, description, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $location, $issue_type, $description, $image_path]);
    $success = "Report submitted successfully!";
}

// Fetch user's reports
$stmt = $pdo->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Accessible Infrastructure</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        /* Navigation Bar */
        .navbar {
            background: linear-gradient(135deg, #0066cc, #004499);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand h1 {
            font-size: 1.5rem;
            margin: 0;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .nav-menu a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        /* Dashboard Container */
        .dashboard-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
            display: flex;
            gap: 25px;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 90px;
        }

        .user-info h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3rem;
            border-bottom: 2px solid #0066cc;
            padding-bottom: 10px;
        }

        .user-info button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .user-info button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Main Content */
        .main-content {
            flex: 1;
        }

        /* Report Form */
        .report-form {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .report-form h2 {
            color: #333;
            margin-bottom: 25px;
            font-size: 1.8rem;
            border-left: 5px solid #0066cc;
            padding-left: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #0066cc;
            box-shadow: 0 0 0 3px rgba(0,102,204,0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #0066cc, #004499);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,102,204,0.3);
        }

        /* Reports List */
        .reports-list {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .reports-list h2 {
            color: #333;
            margin-bottom: 25px;
            font-size: 1.8rem;
            border-left: 5px solid #0066cc;
            padding-left: 15px;
        }

        .report-card {
            background: #f9f9f9;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            border-left: 4px solid #0066cc;
        }

        .report-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }

        .report-header strong {
            font-size: 1.1rem;
            color: #333;
            text-transform: capitalize;
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status.pending {
            background: #ff9800;
            color: white;
        }

        .status.in_progress {
            background: #2196f3;
            color: white;
        }

        .status.resolved {
            background: #4caf50;
            color: white;
        }

        .status.rejected {
            background: #f44336;
            color: white;
        }

        .report-card p {
            color: #666;
            line-height: 1.6;
            margin: 10px 0;
        }

        .report-card small {
            color: #999;
            font-size: 12px;
            display: block;
            margin-top: 10px;
        }

        /* Alerts */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                position: static;
            }
            
            .container {
                flex-direction: column;
                text-align: center;
            }
            
            .nav-menu {
                margin-top: 15px;
            }
            
            .nav-menu a {
                display: inline-block;
                margin: 5px;
            }
            
            .report-header {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* Loading Animation */
        .btn-submit.loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #0066cc;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #004499;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>♿ Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
            </div>
            <div class="nav-menu">
                <a href="user_dashboard.php">📊 Dashboard</a>
                <a href="profile.php">👤 Profile</a>
                <a href="../logout.php">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="sidebar">
            <div class="user-info">
                <h3>♿ Accessibility Settings</h3>
                <button id="screen-reader-mode" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    🔊 Screen Reader Mode
                </button>
                <button id="voice-input" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                    🎤 Voice Input
                </button>
                <button id="increase-font" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    A+ Increase Font
                </button>
                <button id="decrease-font" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                    A- Decrease Font
                </button>
                <button id="high-contrast" style="background: linear-gradient(135deg, #fa709a, #fee140);">
                    🌓 High Contrast
                </button>
            </div>
        </div>

        <div class="main-content">
            <div class="report-form">
                <h2>📝 Report an Infrastructure Issue</h2>
                <?php if(isset($success)): ?>
                    <div class="alert success">✅ <?php echo $success; ?></div>
                <?php endif; ?>
                <form method="POST" enctype="multipart/form-data" id="reportForm">
                    <div class="form-group">
                        <label for="location">📍 Location *</label>
                        <input type="text" id="location" name="location" required 
                               placeholder="e.g., Main Street, Near City Mall"
                               style="border: 2px solid #e0e0e0;">
                    </div>
                    <div class="form-group">
                        <label for="issue_type">⚠️ Issue Type *</label>
                        <select id="issue_type" name="issue_type" required style="border: 2px solid #e0e0e0;">
                            <option value="">Select Issue Type</option>
                            <option value="broken_ramp">♿ Broken Ramp</option>
                            <option value="no_tactile">🔄 Missing Tactile Paving</option>
                            <option value="inaccessible_washroom">🚽 Inaccessible Washroom</option>
                            <option value="broken_elevator">🛗 Broken Elevator</option>
                            <option value="blocked_pathway">🚧 Blocked Pathway</option>
                            <option value="other">❓ Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="description">📄 Description *</label>
                        <textarea id="description" name="description" rows="4" required 
                                  placeholder="Please describe the issue in detail..."
                                  style="border: 2px solid #e0e0e0;"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="image">📸 Upload Photo (Optional)</label>
                        <input type="file" id="image" name="image" accept="image/*"
                               style="border: 2px dashed #e0e0e0; background: #f9f9f9;">
                    </div>
                    <button type="submit" name="submit_report" class="btn-submit" 
                            style="background: linear-gradient(135deg, #0066cc, #004499);">
                        🚀 Submit Report
                    </button>
                </form>
            </div>

            <div class="reports-list">
                <h2>📋 My Submitted Reports</h2>
                <?php if(count($reports) > 0): ?>
                    <?php foreach($reports as $report): ?>
                        <div class="report-card">
                            <div class="report-header">
                                <strong>📌 <?php echo ucfirst(str_replace('_', ' ', htmlspecialchars($report['issue_type']))); ?></strong>
                                <span class="status <?php echo $report['status']; ?>">
                                    <?php 
                                    $status_icon = [
                                        'pending' => '⏳',
                                        'in_progress' => '🔄',
                                        'resolved' => '✅',
                                        'rejected' => '❌'
                                    ];
                                    echo $status_icon[$report['status']] . ' ' . ucfirst($report['status']); 
                                    ?>
                                </span>
                            </div>
                            <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($report['location']); ?></p>
                            <p><strong>📝 Description:</strong> <?php echo htmlspecialchars($report['description']); ?></p>
                            <?php if($report['image_path']): ?>
                                <p><strong>📸 Photo:</strong> <a href="../<?php echo $report['image_path']; ?>" target="_blank" style="color: #0066cc;">View Image</a></p>
                            <?php endif; ?>
                            <small>📅 Reported on: <?php echo date('F j, Y, g:i a', strtotime($report['created_at'])); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #999;">
                        <p style="font-size: 3rem;">📭</p>
                        <p>No reports submitted yet.</p>
                        <p style="font-size: 14px;">Use the form above to report your first infrastructure issue!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // JavaScript for accessibility features
        document.addEventListener('DOMContentLoaded', function() {
            
            // Font size controls
            const increaseFont = document.getElementById('increase-font');
            const decreaseFont = document.getElementById('decrease-font');
            
            if(increaseFont) {
                increaseFont.addEventListener('click', function() {
                    document.body.style.fontSize = '18px';
                    localStorage.setItem('fontSize', 'large');
                });
            }
            
            if(decreaseFont) {
                decreaseFont.addEventListener('click', function() {
                    document.body.style.fontSize = '16px';
                    localStorage.setItem('fontSize', 'normal');
                });
            }
            
            // High contrast mode
            const highContrast = document.getElementById('high-contrast');
            if(highContrast) {
                highContrast.addEventListener('click', function() {
                    document.body.classList.toggle('high-contrast');
                    const isHighContrast = document.body.classList.contains('high-contrast');
                    localStorage.setItem('highContrast', isHighContrast);
                    
                    if(isHighContrast) {
                        document.body.style.background = '#000';
                        document.body.style.color = '#fff';
                    } else {
                        document.body.style.background = '';
                        document.body.style.color = '';
                    }
                });
            }
            
            // Load saved preferences
            if(localStorage.getItem('fontSize') === 'large') {
                document.body.style.fontSize = '18px';
            }
            
            if(localStorage.getItem('highContrast') === 'true') {
                document.body.classList.add('high-contrast');
                document.body.style.background = '#000';
                document.body.style.color = '#fff';
            }
            
            // Screen reader mode
            const screenReaderBtn = document.getElementById('screen-reader-mode');
            if(screenReaderBtn) {
                screenReaderBtn.addEventListener('click', function() {
                    alert('🔊 Screen reader mode activated! This website is optimized for NVDA, JAWS, and VoiceOver.');
                });
            }
            
            // Voice input
            const voiceInputBtn = document.getElementById('voice-input');
            const descriptionField = document.getElementById('description');
            
            if(voiceInputBtn && 'webkitSpeechRecognition' in window) {
                const recognition = new webkitSpeechRecognition();
                recognition.continuous = false;
                recognition.lang = 'en-US';
                
                voiceInputBtn.addEventListener('click', function() {
                    recognition.start();
                    voiceInputBtn.textContent = '🎤 Listening...';
                });
                
                recognition.onresult = function(event) {
                    if(descriptionField) {
                        descriptionField.value = event.results[0][0].transcript;
                        voiceInputBtn.textContent = '🎤 Voice Input';
                    }
                };
                
                recognition.onerror = function() {
                    voiceInputBtn.textContent = '🎤 Voice Input';
                    alert('Voice recognition failed. Please try again.');
                };
            } else if(voiceInputBtn) {
                voiceInputBtn.disabled = true;
                voiceInputBtn.title = 'Voice input not supported in this browser';
                voiceInputBtn.style.opacity = '0.5';
            }
            
            // Form submission loading state
            const reportForm = document.getElementById('reportForm');
            const submitBtn = document.querySelector('.btn-submit');
            
            if(reportForm) {
                reportForm.addEventListener('submit', function() {
                    submitBtn.textContent = '⏳ Submitting...';
                    submitBtn.classList.add('loading');
                });
            }
            
            // Live location button (optional)
            const locationInput = document.getElementById('location');
            if(locationInput && 'geolocation' in navigator) {
                const getLocationBtn = document.createElement('button');
                getLocationBtn.textContent = '📍 Use My Location';
                getLocationBtn.type = 'button';
                getLocationBtn.style.marginTop = '10px';
                getLocationBtn.style.padding = '8px';
                getLocationBtn.style.background = '#4caf50';
                getLocationBtn.style.color = 'white';
                getLocationBtn.style.border = 'none';
                getLocationBtn.style.borderRadius = '5px';
                getLocationBtn.style.cursor = 'pointer';
                
                getLocationBtn.addEventListener('click', function() {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        locationInput.value = `Lat: ${lat}, Lng: ${lng}`;
                    }, function() {
                        alert('Unable to get your location. Please enter manually.');
                    });
                });
                
                locationInput.parentNode.appendChild(getLocationBtn);
            }
        });
    </script>
</body>
</html>