<?php
echo "<h1>Database Fix Script</h1>";

$conn = mysqli_connect('localhost', 'root', '', 'expense_tracker');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<p>Connected to database successfully!</p>";

// Check if user_id column exists in transactions
$result = mysqli_query($conn, "SHOW COLUMNS FROM transactions LIKE 'user_id'");
if (mysqli_num_rows($result) == 0) {
    echo "<p>Adding user_id column to transactions table...</p>";
    mysqli_query($conn, "ALTER TABLE transactions ADD COLUMN user_id INT NULL");
    echo "<p>✓ user_id column added to transactions</p>";
}

// Check if users table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) == 0) {
    echo "<p>Creating users table...</p>";
    mysqli_query($conn, "CREATE TABLE users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL
    )");
    echo "<p>✓ users table created</p>";
    
    // Create admin user
    $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, email, password, full_name) VALUES 
        ('admin', 'admin@example.com', '$hashed_password', 'Administrator')");
    echo "<p>✓ Admin user created (username: admin, password: admin123)</p>";
}

// Update existing transactions to belong to admin
$result = mysqli_query($conn, "SELECT id FROM users LIMIT 1");
if ($row = mysqli_fetch_assoc($result)) {
    $admin_id = $row['id'];
    mysqli_query($conn, "UPDATE transactions SET user_id = $admin_id WHERE user_id IS NULL");
    echo "<p>✓ Existing transactions assigned to admin user</p>";
}

// Make user_id NOT NULL
mysqli_query($conn, "ALTER TABLE transactions MODIFY user_id INT NOT NULL");
echo "<p>✓ user_id column set to NOT NULL</p>";

// Add foreign key
mysqli_query($conn, "ALTER TABLE transactions ADD CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
echo "<p>✓ Foreign key constraint added</p>";

// Fix categories table
$result = mysqli_query($conn, "SHOW COLUMNS FROM categories LIKE 'user_id'");
if (mysqli_num_rows($result) == 0) {
    mysqli_query($conn, "ALTER TABLE categories ADD COLUMN user_id INT NULL");
    echo "<p>✓ user_id column added to categories</p>";
}

// Set default categories to global
mysqli_query($conn, "UPDATE categories SET user_id = NULL WHERE user_id IS NULL");
echo "<p>✓ Categories set to global</p>";

// Insert default categories if missing
$default_categories = ['Food', 'Transport', 'Shopping', 'Entertainment', 'Bills', 'Healthcare', 'Education', 'Other'];
foreach ($default_categories as $category) {
    mysqli_query($conn, "INSERT IGNORE INTO categories (user_id, name) VALUES (NULL, '$category')");
}
echo "<p>✓ Default categories added</p>";

echo "<h3 style='color: green;'>Database fix completed successfully!</h3>";
echo "<p>You can now <a href='login.php'>click here to login</a></p>";
echo "<p>Default admin login: username: admin, password: admin123</p>";
?>