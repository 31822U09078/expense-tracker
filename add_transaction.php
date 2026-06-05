<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $type = $_POST['transaction_type'];
    
    if (addTransaction($conn, $amount, $category, $description, $date, $type)) {
        $_SESSION['message'] = "Transaction added successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error adding transaction!";
    }
}

$categories = getAllCategories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction - Smart Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
            padding-left: 30px;
        }
        .content {
            padding: 20px;
            background: #f8f9fa;
            min-height: 100vh;
        }
        .user-info {
            color: white;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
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
                <div class="user-info">
                    <i class="fas fa-user-circle me-2"></i>
                    Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?: $_SESSION['username']); ?>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                    <a href="add_transaction.php" style="background: rgba(255,255,255,0.1);"><i class="fas fa-plus-circle me-2"></i> Add Transaction</a>
                    <a href="transactions.php"><i class="fas fa-list me-2"></i> All Transactions</a>
                    <a href="categories.php"><i class="fas fa-tags me-2"></i> Categories</a>
                    <a href="reports.php"><i class="fas fa-chart-bar me-2"></i> Reports</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>
            
            <div class="col-md-10 p-0">
                <nav class="navbar navbar-light bg-white shadow-sm px-4">
                    <div class="container-fluid">
                        <span class="navbar-brand fw-bold">Add New Transaction</span>
                        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                    </div>
                </nav>
                
                <div class="content">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="card shadow-sm">
                                    <div class="card-header">
                                        <h4 class="mb-0">Transaction Details</h4>
                                    </div>
                                    <div class="card-body">
                                        <?php if (isset($error)): ?>
                                            <div class="alert alert-danger"><?php echo $error; ?></div>
                                        <?php endif; ?>
                                        
                                        <?php if (isset($_SESSION['message'])): ?>
                                            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                                                <?php echo $_SESSION['message']; 
                                                unset($_SESSION['message']);
                                                unset($_SESSION['message_type']);
                                                ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <form method="POST">
                                            <div class="mb-3">
                                                <label for="transaction_type" class="form-label">Transaction Type</label>
                                                <select class="form-select" id="transaction_type" name="transaction_type" required>
                                                    <option value="expense">Expense</option>
                                                    <option value="income">Income</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="amount" class="form-label">Amount (₹)</label>
                                                <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="category" class="form-label">Category</label>
                                                <select class="form-select" id="category" name="category" required>
                                                    <?php foreach ($categories as $category): ?>
                                                        <option value="<?php echo htmlspecialchars($category['name']); ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter description..."></textarea>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="date" class="form-label">Date</label>
                                                <input type="date" class="form-control" id="date" name="date" required>
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <button type="submit" class="btn btn-primary">Add Transaction</button>
                                                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('date').value = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>