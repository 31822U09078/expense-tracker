<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Smart Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.1);
            padding-left: 30px;
        }
        .content {
            padding: 20px;
            background: #f8f9fa;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 sidebar">
                <div class="text-center py-4">
                    <i class="fas fa-chart-line fa-3x text-white"></i>
                    <h4 class="text-white mt-2">Expense Tracker</h4>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                    <a href="add_transaction.php"><i class="fas fa-plus-circle me-2"></i> Add Transaction</a>
                    <a href="transactions.php"><i class="fas fa-list me-2"></i> All Transactions</a>
                    <a href="categories.php"><i class="fas fa-tags me-2"></i> Categories</a>
                    <a href="reports.php" class="active"><i class="fas fa-chart-bar me-2"></i> Reports</a>
                </nav>
            </div>
            
            <div class="col-md-10 p-0">
                <nav class="navbar navbar-light bg-white shadow-sm px-4">
                    <div class="container-fluid">
                        <span class="navbar-brand fw-bold">Financial Reports</span>
                        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                    </div>
                </nav>
                
                <div class="content">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h4 class="mb-0">Generate Reports</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label for="reportType" class="form-label">Report Type</label>
                                    <select id="reportType" class="form-select">
                                        <option value="monthly">Monthly Report</option>
                                        <option value="category">Category Report</option>
                                        <option value="yearly">Yearly Report</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <button onclick="loadReport()" class="btn btn-primary w-100">Generate Report</button>
                                </div>
                            </div>
                            
                            <div id="reportContent">
                                <div class="text-center py-5">
                                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                    <p>Select a report type and click Generate to view report</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function loadReport() {
            var reportType = document.getElementById('reportType').value;
            var reportContent = document.getElementById('reportContent');
            
            fetch(`get_report_data.php?type=${reportType}`)
                .then(response => response.json())
                .then(data => {
                    if (reportType === 'monthly') {
                        displayMonthlyReport(data);
                    } else if (reportType === 'category') {
                        displayCategoryReport(data);
                    } else if (reportType === 'yearly') {
                        displayYearlyReport(data);
                    }
                });
        }
        
        function displayMonthlyReport(data) {
            var months = [...new Set(data.map(d => d.month))];
            var incomes = months.map(month => {
                var item = data.find(d => d.month === month && d.type === 'income');
                return item ? parseFloat(item.total) : 0;
            });
            var expenses = months.map(month => {
                var item = data.find(d => d.month === month && d.type === 'expense');
                return item ? parseFloat(item.total) : 0;
            });
            
            var html = `
                <canvas id="reportChart" height="100"></canvas>
                <div class="table-responsive mt-4">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Income</th>
                                <th>Expenses</th>
                                <th>Savings</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            for (var i = 0; i < months.length; i++) {
                var savings = incomes[i] - expenses[i];
                html += `
                    <tr>
                        <td>${months[i]}</td>
                        <td class="text-success">₹${incomes[i].toFixed(2)}</td>
                        <td class="text-danger">₹${expenses[i].toFixed(2)}</td>
                        <td class="${savings >= 0 ? 'text-success' : 'text-danger'}">₹${savings.toFixed(2)}</td>
                    </tr>
                `;
            }
            
            html += `</tbody></table></div>`;
            document.getElementById('reportContent').innerHTML = html;
            
            var ctx = document.getElementById('reportChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Income',
                        data: incomes,
                        backgroundColor: 'rgba(40, 167, 69, 0.5)'
                    }, {
                        label: 'Expenses',
                        data: expenses,
                        backgroundColor: 'rgba(220, 53, 69, 0.5)'
                    }]
                }
            });
        }
        
        function displayCategoryReport(data) {
            var categories = data.map(d => d.category);
            var amounts = data.map(d => parseFloat(d.total));
            var total = amounts.reduce((a, b) => a + b, 0);
            
            var html = `
                <canvas id="reportChart" height="100"></canvas>
                <div class="table-responsive mt-4">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            for (var i = 0; i < categories.length; i++) {
                var percentage = (amounts[i] / total * 100).toFixed(2);
                html += `
                    <tr>
                        <td>${categories[i]}</td>
                        <td>₹${amounts[i].toFixed(2)}</td>
                        <td>${percentage}%</td>
                    </tr>
                `;
            }
            
            html += `</tbody></table></div>`;
            document.getElementById('reportContent').innerHTML = html;
            
            var ctx = document.getElementById('reportChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: categories,
                    datasets: [{
                        data: amounts,
                        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
                    }]
                }
            });
        }
        
        function displayYearlyReport(data) {
            var years = data.map(d => d.year);
            var incomes = data.map(d => parseFloat(d.income));
            var expenses = data.map(d => parseFloat(d.expense));
            
            var html = `
                <canvas id="reportChart" height="100"></canvas>
                <div class="table-responsive mt-4">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Year</th>
                                <th>Income</th>
                                <th>Expenses</th>
                                <th>Savings</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            for (var i = 0; i < years.length; i++) {
                var savings = incomes[i] - expenses[i];
                html += `
                    <tr>
                        <td>${years[i]}</td>
                        <td class="text-success">₹${incomes[i].toFixed(2)}</td>
                        <td class="text-danger">₹${expenses[i].toFixed(2)}</td>
                        <td class="${savings >= 0 ? 'text-success' : 'text-danger'}">₹${savings.toFixed(2)}</td>
                    </tr>
                `;
            }
            
            html += `</tbody></table></div>`;
            document.getElementById('reportContent').innerHTML = html;
            
            var ctx = document.getElementById('reportChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: years,
                    datasets: [{
                        label: 'Income',
                        data: incomes,
                        borderColor: 'green',
                        tension: 0.4
                    }, {
                        label: 'Expenses',
                        data: expenses,
                        borderColor: 'red',
                        tension: 0.4
                    }]
                }
            });
        }
    </script>
</body>
</html>