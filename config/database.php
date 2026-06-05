<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'expense_tracker';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to get current user ID
function getCurrentUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to get total income for current user
function getTotalIncome($conn) {
    $user_id = getCurrentUserId();
    if (!$user_id) return 0;
    
    $query = "SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE user_id = ? AND type = 'income'";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Function to get total expenses for current user
function getTotalExpenses($conn) {
    $user_id = getCurrentUserId();
    if (!$user_id) return 0;
    
    $query = "SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE user_id = ? AND type = 'expense'";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// Function to get expenses by category for current user
function getExpensesByCategory($conn) {
    $user_id = getCurrentUserId();
    if (!$user_id) return [];
    
    $query = "SELECT category, SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'expense' GROUP BY category ORDER BY total DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Function to get monthly trend for current user
function getMonthlyTrend($conn) {
    $user_id = getCurrentUserId();
    if (!$user_id) return [];
    
    $query = "SELECT 
        DATE_FORMAT(date, '%Y-%m') as month,
        SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
        SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
        FROM transactions 
        WHERE user_id = ?
        GROUP BY DATE_FORMAT(date, '%Y-%m')
        ORDER BY month DESC 
        LIMIT 6";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return array_reverse($data);
}

// Function to get recent transactions for current user
function getRecentTransactions($conn, $limit = 10) {
    $user_id = getCurrentUserId();
    if (!$user_id) return [];
    
    $query = "SELECT * FROM transactions WHERE user_id = ? ORDER BY date DESC, created_at DESC LIMIT ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Function to get all transactions with pagination for current user
function getAllTransactions($conn, $limit = 10, $offset = 0) {
    $user_id = getCurrentUserId();
    if (!$user_id) return [];
    
    $query = "SELECT * FROM transactions WHERE user_id = ? ORDER BY date DESC, created_at DESC LIMIT ? OFFSET ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iii", $user_id, $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Function to get total transactions count for current user
function getTransactionsCount($conn) {
    $user_id = getCurrentUserId();
    if (!$user_id) return 0;
    
    $query = "SELECT COUNT(*) as count FROM transactions WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row['count'];
}

// Function to get transaction by ID for current user
function getTransactionById($conn, $id) {
    $user_id = getCurrentUserId();
    if (!$user_id) return null;
    
    $query = "SELECT * FROM transactions WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Function to add transaction for current user
function addTransaction($conn, $amount, $category, $description, $date, $type) {
    $user_id = getCurrentUserId();
    if (!$user_id) return false;
    
    $query = "INSERT INTO transactions (user_id, amount, category, description, date, type) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "idssss", $user_id, $amount, $category, $description, $date, $type);
    return mysqli_stmt_execute($stmt);
}

// Function to update transaction for current user
function updateTransaction($conn, $id, $amount, $category, $description, $date, $type) {
    $user_id = getCurrentUserId();
    if (!$user_id) return false;
    
    $query = "UPDATE transactions SET amount = ?, category = ?, description = ?, date = ?, type = ? WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "dssssii", $amount, $category, $description, $date, $type, $id, $user_id);
    return mysqli_stmt_execute($stmt);
}

// Function to delete transaction for current user
function deleteTransaction($conn, $id) {
    $user_id = getCurrentUserId();
    if (!$user_id) return false;
    
    $query = "DELETE FROM transactions WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
    return mysqli_stmt_execute($stmt);
}

// Function to get categories for current user (including global)
function getAllCategories($conn) {
    $user_id = getCurrentUserId();
    if (!$user_id) return [];
    
    $query = "SELECT * FROM categories WHERE user_id IS NULL OR user_id = ? ORDER BY name";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Function to add category for current user
function addCategory($conn, $name) {
    $user_id = getCurrentUserId();
    if (!$user_id) return false;
    
    $query = "INSERT INTO categories (user_id, name) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "is", $user_id, $name);
    return mysqli_stmt_execute($stmt);
}

// Function to delete category for current user
function deleteCategory($conn, $id) {
    $user_id = getCurrentUserId();
    if (!$user_id) return false;
    
    // Check if category belongs to user
    $query = "SELECT user_id FROM categories WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $category = mysqli_fetch_assoc($result);
    
    if (!$category || ($category['user_id'] != $user_id && $category['user_id'] !== null)) {
        return false;
    }
    
    // Check if category has transactions
    $query = "SELECT COUNT(*) as count FROM transactions WHERE user_id = ? AND category = (SELECT name FROM categories WHERE id = ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    
    if ($row['count'] > 0) {
        return false;
    }
    
    $query = "DELETE FROM categories WHERE id = ? AND (user_id = ? OR user_id IS NULL)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
    return mysqli_stmt_execute($stmt);
}

// Function to search transactions for current user
function searchTransactions($conn, $query) {
    $user_id = getCurrentUserId();
    if (!$user_id) return [];
    
    $searchTerm = "%{$query}%";
    $sql = "SELECT * FROM transactions WHERE user_id = ? AND (description LIKE ? OR category LIKE ?) ORDER BY date DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iss", $user_id, $searchTerm, $searchTerm);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Function to get report data for current user
function getReportData($conn, $type) {
    $user_id = getCurrentUserId();
    if (!$user_id) return [];
    
    if ($type == 'monthly') {
        $query = "SELECT DATE_FORMAT(date, '%Y-%m') as month, type, SUM(amount) as total FROM transactions WHERE user_id = ? GROUP BY month, type ORDER BY month DESC";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
    } elseif ($type == 'category') {
        $query = "SELECT category, SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'expense' GROUP BY category ORDER BY total DESC";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
    } elseif ($type == 'yearly') {
        $query = "SELECT YEAR(date) as year, SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income, SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense FROM transactions WHERE user_id = ? GROUP BY year ORDER BY year DESC";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
    } else {
        return [];
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Function to register new user
function registerUser($conn, $username, $email, $password, $full_name) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashed_password, $full_name);
    return mysqli_stmt_execute($stmt);
}

// Function to login user
function loginUser($conn, $username, $password) {
    $query = "SELECT id, username, email, full_name, password FROM users WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        
        // Update last login
        $updateQuery = "UPDATE users SET last_login = NOW() WHERE id = ?";
        $updateStmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($updateStmt, "i", $user['id']);
        mysqli_stmt_execute($updateStmt);
        
        return true;
    }
    return false;
}

// Function to logout user
function logoutUser() {
    session_destroy();
    return true;
}
?>
