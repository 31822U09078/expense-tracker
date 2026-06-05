<?php
// Start session for flash messages
session_start();

$generated_hash = '';
$original_password = '';
$hash_type = 'PASSWORD_DEFAULT';
$hash_info = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate'])) {
    $plaintext_password = $_POST['password'];
    $hash_type = $_POST['hash_type'];
    $original_password = $plaintext_password;
    
    if (empty($plaintext_password)) {
        $error = "Please enter a password to hash!";
    } else {
        // Generate hash based on selected algorithm
        switch ($hash_type) {
            case 'PASSWORD_DEFAULT':
                $generated_hash = password_hash($plaintext_password, PASSWORD_DEFAULT);
                $hash_info = "Uses bcrypt algorithm (default) - 60 characters, cost factor 10";
                break;
            case 'PASSWORD_BCRYPT':
                $options = ['cost' => 12];
                $generated_hash = password_hash($plaintext_password, PASSWORD_BCRYPT, $options);
                $hash_info = "Blowfish crypt algorithm - 60 characters, cost factor 12 (more secure)";
                break;
            case 'PASSWORD_ARGON2I':
                $generated_hash = password_hash($plaintext_password, PASSWORD_ARGON2I);
                $hash_info = "Argon2i algorithm - Modern and memory-hard algorithm";
                break;
            case 'PASSWORD_ARGON2ID':
                $generated_hash = password_hash($plaintext_password, PASSWORD_ARGON2ID);
                $hash_info = "Argon2id algorithm - Latest and most secure algorithm (requires PHP 7.3+)";
                break;
            case 'MD5':
                $generated_hash = md5($plaintext_password);
                $hash_info = "MD5 - 32 characters (NOT secure, only for legacy systems)";
                break;
            case 'SHA1':
                $generated_hash = sha1($plaintext_password);
                $hash_info = "SHA-1 - 40 characters (NOT secure, only for legacy systems)";
                break;
            case 'SHA256':
                $generated_hash = hash('sha256', $plaintext_password);
                $hash_info = "SHA-256 - 64 characters (Secure, good for APIs)";
                break;
            case 'SHA512':
                $generated_hash = hash('sha512', $plaintext_password);
                $hash_info = "SHA-512 - 128 characters (Very secure)";
                break;
            default:
                $generated_hash = password_hash($plaintext_password, PASSWORD_DEFAULT);
                $hash_info = "Uses bcrypt algorithm (default)";
        }
        
        $_SESSION['last_hash'] = $generated_hash;
        $_SESSION['last_password'] = $plaintext_password;
    }
}

// Handle verify password request
$verification_result = '';
$verify_password = '';
$verify_hash = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify'])) {
    $verify_password = $_POST['verify_password'];
    $verify_hash = $_POST['verify_hash'];
    
    if (empty($verify_password) || empty($verify_hash)) {
        $verification_result = '<div class="alert alert-warning">Please provide both password and hash to verify!</div>';
    } else {
        if (password_verify($verify_password, $verify_hash)) {
            $verification_result = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>✓ Verification Successful! The password matches the hash.</div>';
        } else {
            $verification_result = '<div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>✗ Verification Failed! The password does NOT match the hash.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Hash Generator - Smart Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            padding: 50px 20px;
        }
        .hash-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border: none;
        }
        .card-body {
            padding: 30px;
        }
        .hash-output {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            word-break: break-all;
            font-size: 14px;
        }
        .btn-copy {
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-copy:hover {
            transform: scale(1.05);
        }
        .info-badge {
            background: #e7f3ff;
            color: #0066cc;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        .algorithm-select {
            font-weight: bold;
        }
        .result-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .feature-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #667eea;
        }
        hr {
            margin: 30px 0;
        }
        .btn-generate {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: bold;
            transition: transform 0.3s;
        }
        .btn-generate:hover {
            transform: translateY(-2px);
            color: white;
        }
        .btn-verify {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: bold;
        }
        .btn-verify:hover {
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Hash Generator Card -->
                <div class="hash-card">
                    <div class="card-header text-center">
                        <i class="fas fa-key fa-3x mb-3"></i>
                        <h2 class="mb-0">Password Hash Generator</h2>
                        <p class="mb-0 mt-2">Generate secure password hashes for your database</p>
                    </div>
                    <div class="card-body">
                        <!-- Generator Form -->
                        <form method="POST">
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Plain Text Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="text" class="form-control" id="password" name="password" 
                                           value="<?php echo htmlspecialchars($original_password); ?>" 
                                           placeholder="Enter password to hash..." required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="generateRandomPassword()">
                                        <i class="fas fa-random"></i> Generate
                                    </button>
                                </div>
                                <small class="text-muted">Enter any password or click "Generate" for a random secure password</small>
                            </div>
                            
                            <div class="mb-4">
                                <label for="hash_type" class="form-label fw-bold">
                                    <i class="fas fa-code-branch me-2"></i>Hashing Algorithm
                                </label>
                                <select class="form-select" id="hash_type" name="hash_type" required>
                                    <option value="PASSWORD_DEFAULT" <?php echo $hash_type == 'PASSWORD_DEFAULT' ? 'selected' : ''; ?>>
                                        🔐 PASSWORD_DEFAULT (bcrypt - Recommended)
                                    </option>
                                    <option value="PASSWORD_BCRYPT" <?php echo $hash_type == 'PASSWORD_BCRYPT' ? 'selected' : ''; ?>>
                                        🛡️ PASSWORD_BCRYPT (Blowfish - More Secure)
                                    </option>
                                    <?php if (defined('PASSWORD_ARGON2I')): ?>
                                    <option value="PASSWORD_ARGON2I" <?php echo $hash_type == 'PASSWORD_ARGON2I' ? 'selected' : ''; ?>>
                                        ⚡ PASSWORD_ARGON2I (Argon2i - Modern)
                                    </option>
                                    <?php endif; ?>
                                    <?php if (defined('PASSWORD_ARGON2ID')): ?>
                                    <option value="PASSWORD_ARGON2ID" <?php echo $hash_type == 'PASSWORD_ARGON2ID' ? 'selected' : ''; ?>>
                                        🚀 PASSWORD_ARGON2ID (Argon2id - Most Secure)
                                    </option>
                                    <?php endif; ?>
                                    <option value="SHA256" <?php echo $hash_type == 'SHA256' ? 'selected' : ''; ?>>
                                        🔒 SHA-256 (Secure Hash - 64 chars)
                                    </option>
                                    <option value="SHA512" <?php echo $hash_type == 'SHA512' ? 'selected' : ''; ?>>
                                        🔐 SHA-512 (Very Secure - 128 chars)
                                    </option>
                                    <option value="MD5" <?php echo $hash_type == 'MD5' ? 'selected' : ''; ?>>
                                        ⚠️ MD5 (Insecure - Legacy Only)
                                    </option>
                                    <option value="SHA1" <?php echo $hash_type == 'SHA1' ? 'selected' : ''; ?>>
                                        ⚠️ SHA-1 (Insecure - Legacy Only)
                                    </option>
                                </select>
                                <small class="text-muted" id="algoInfo"><?php echo $hash_info ?: "Select an algorithm to see details"; ?></small>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" name="generate" class="btn btn-generate btn-lg">
                                    <i class="fas fa-microchip me-2"></i> Generate Hash
                                </button>
                            </div>
                        </form>
                        
                        <?php if ($generated_hash): ?>
                        <div class="result-box mt-4">
                            <h5 class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Generated Hash Result
                            </h5>
                            <div class="hash-output" id="hashOutput">
                                <?php echo htmlspecialchars($generated_hash); ?>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <button class="btn btn-primary btn-copy w-100" onclick="copyToClipboard()">
                                        <i class="fas fa-copy me-2"></i> Copy Hash
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button class="btn btn-info btn-copy w-100" onclick="copyPHPCode()">
                                        <i class="fas fa-code me-2"></i> Copy PHP Code
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3 p-3 bg-light rounded">
                                <strong><i class="fas fa-info-circle me-2"></i>PHP Code to use this hash:</strong>
                                <pre class="mb-0 mt-2" style="background: #2d2d2d; color: #f8f8f2; padding: 10px; border-radius: 5px; overflow-x: auto;">
<code id="phpCode">// Store this hash in your database
$hash = "<?php echo htmlspecialchars($generated_hash); ?>";

// To verify a user's password later:
if (password_verify($user_input_password, $hash)) {
    echo "Password is correct!";
} else {
    echo "Invalid password!";
}</code></pre>
                            </div>
                            <div class="mt-3">
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-shield-alt me-2"></i>
                                    <strong>Hash Details:</strong>
                                    <ul class="mb-0 mt-2">
                                        <li><strong>Algorithm:</strong> <?php echo $hash_type; ?></li>
                                        <li><strong>Hash Length:</strong> <?php echo strlen($generated_hash); ?> characters</li>
                                        <li><strong>Original Password:</strong> <?php echo htmlspecialchars($original_password); ?></li>
                                        <li><strong>Generated:</strong> <?php echo date('Y-m-d H:i:s'); ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Password Verifier Card -->
                <div class="hash-card">
                    <div class="card-header text-center">
                        <i class="fas fa-check-double fa-3x mb-3"></i>
                        <h3 class="mb-0">Password Hash Verifier</h3>
                        <p class="mb-0 mt-2">Verify if a password matches a stored hash</p>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="verify_password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Password to Verify
                                </label>
                                <input type="text" class="form-control" id="verify_password" name="verify_password" 
                                       value="<?php echo htmlspecialchars($verify_password); ?>" 
                                       placeholder="Enter password to check...">
                            </div>
                            
                            <div class="mb-3">
                                <label for="verify_hash" class="form-label fw-bold">
                                    <i class="fas fa-hashtag me-2"></i>Hash to Compare
                                </label>
                                <textarea class="form-control" id="verify_hash" name="verify_hash" rows="3" 
                                          placeholder="Paste the hash here..."><?php echo htmlspecialchars($verify_hash); ?></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" name="verify" class="btn btn-verify">
                                    <i class="fas fa-search me-2"></i> Verify Password
                                </button>
                            </div>
                        </form>
                        
                        <?php if ($verification_result): ?>
                            <div class="mt-4">
                                <?php echo $verification_result; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Information Card -->
                <div class="hash-card">
                    <div class="card-header text-center">
                        <i class="fas fa-info-circle fa-3x mb-3"></i>
                        <h3 class="mb-0">About Password Hashing</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <h5>Why Hash Passwords?</h5>
                                <p class="small">Never store passwords in plain text. Hashing protects user data even if database is compromised.</p>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="feature-icon">
                                    <i class="fas fa-sync-alt"></i>
                                </div>
                                <h5>One-Way Function</h5>
                                <p class="small">Hashing is one-way - you cannot convert a hash back to the original password.</p>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="feature-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h5>Salt & Cost Factors</h5>
                                <p class="small">Modern algorithms add random salt and adjustable cost factors to prevent brute force attacks.</p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h5 class="mb-3"><i class="fas fa-gavel me-2"></i>Best Practices</h5>
                        <ul>
                            <li><strong>Always use PASSWORD_DEFAULT</strong> or PASSWORD_BCRYPT for password storage</li>
                            <li><strong>Never use MD5 or SHA1</strong> for password hashing - they are too fast and insecure</li>
                            <li><strong>Use password_verify()</strong> to check passwords, never compare hashes directly</li>
                            <li><strong>Increase cost factor</strong> as hardware gets faster (default is 10-12)</li>
                            <li><strong>Re-hash user passwords</strong> when they login if algorithm becomes outdated</li>
                        </ul>
                        
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Important:</strong> The generated hash includes the algorithm, cost factor, and salt automatically. Use <code>password_verify()</code> function to verify passwords.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Update algorithm info when selection changes
        document.getElementById('hash_type').addEventListener('change', function() {
            const algo = this.value;
            let info = '';
            switch(algo) {
                case 'PASSWORD_DEFAULT':
                    info = 'Uses bcrypt algorithm (default) - 60 characters, cost factor 10';
                    break;
                case 'PASSWORD_BCRYPT':
                    info = 'Blowfish crypt algorithm - 60 characters, cost factor 12 (more secure)';
                    break;
                case 'PASSWORD_ARGON2I':
                    info = 'Argon2i algorithm - Modern and memory-hard algorithm';
                    break;
                case 'PASSWORD_ARGON2ID':
                    info = 'Argon2id algorithm - Latest and most secure algorithm (requires PHP 7.3+)';
                    break;
                case 'MD5':
                    info = 'MD5 - 32 characters (NOT secure, only for legacy systems)';
                    break;
                case 'SHA1':
                    info = 'SHA-1 - 40 characters (NOT secure, only for legacy systems)';
                    break;
                case 'SHA256':
                    info = 'SHA-256 - 64 characters (Secure, good for APIs)';
                    break;
                case 'SHA512':
                    info = 'SHA-512 - 128 characters (Very secure)';
                    break;
            }
            document.getElementById('algoInfo').innerHTML = info;
        });
        
        // Generate random password
        function generateRandomPassword() {
            const length = 16;
            const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+";
            let password = "";
            for (let i = 0; i < length; i++) {
                password += charset.charAt(Math.floor(Math.random() * charset.length));
            }
            document.getElementById('password').value = password;
        }
        
        // Copy hash to clipboard
        function copyToClipboard() {
            const hashText = document.getElementById('hashOutput').innerText;
            navigator.clipboard.writeText(hashText).then(function() {
                showToast('Hash copied to clipboard!', 'success');
            });
        }
        
        // Copy PHP code to clipboard
        function copyPHPCode() {
            const phpCode = document.getElementById('phpCode').innerText;
            navigator.clipboard.writeText(phpCode).then(function() {
                showToast('PHP code copied to clipboard!', 'success');
            });
        }
        
        // Show toast notification
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
            toast.style.zIndex = '9999';
            toast.innerHTML = `<i class="fas fa-check-circle me-2"></i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        }
        
        // Auto-fill hash from generated hash to verifier
        <?php if ($generated_hash): ?>
        document.getElementById('verify_hash').value = '<?php echo addslashes($generated_hash); ?>';
        <?php endif; ?>
    </script>
</body>
</html>