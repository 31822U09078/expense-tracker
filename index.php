<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Expense Tracker - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .feature-card {
            border-radius: 15px;
            transition: transform 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-white">
                    <h1 class="display-4 fw-bold mb-4">Smart Expense Tracker</h1>
                    <p class="lead mb-4">Take control of your finances with our easy-to-use expense tracking system. Track income, monitor expenses, and achieve your financial goals!</p>
                    <a href="dashboard.php" class="btn btn-custom btn-lg">
                        <i class="fas fa-rocket me-2"></i>Get Started
                    </a>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-lg">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-chart-line fa-4x text-primary"></i>
                            </div>
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <i class="fas fa-chart-pie fa-2x text-success mb-2"></i>
                                    <p>Visual Analytics</p>
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-download fa-2x text-info mb-2"></i>
                                    <p>Export Data</p>
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-mobile-alt fa-2x text-warning mb-2"></i>
                                    <p>Responsive Design</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <h2 class="text-center mb-5">Key Features</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-plus-circle fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Easy Transaction Entry</h5>
                        <p class="card-text">Quickly add income and expenses with our simple form.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Real-time Analytics</h5>
                        <p class="card-text">View your spending patterns with interactive charts.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-file-export fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Export Reports</h5>
                        <p class="card-text">Download your data as CSV for further analysis.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>