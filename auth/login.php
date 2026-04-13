<?php
session_start();
if (!empty($_SESSION['login'])) {
    header('Location: ../dashboard.php');
    exit;
}
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
$page_title = 'Masuk Inventaris';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow-sm" style="width: 380px;">
        <div class="card-body p-4">
            <h4 class="card-title mb-3">Login Inventaris</h4>
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form action="proses_login.php" method="post" class="validate-form" id="formLogin">
                <div class="mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" id="username" class="form-control" 
                           placeholder="Masukkan username" 
                           minlength="3" maxlength="50"
                           required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" id="password" class="form-control" 
                           placeholder="Masukkan password" 
                           minlength="6" maxlength="100"
                           required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
            <div class="mt-3 text-muted small">
                Username: <strong>admin</strong> / Password: <strong>admin123</strong>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formLogin = document.getElementById('formLogin');
        if (formLogin) {
            formLogin.addEventListener('submit', function(event) {
                const username = document.getElementById('username');
                const password = document.getElementById('password');
                let isValid = true;

                // Validasi Username
                if (username && username.value.trim() === '') {
                    alert('Username wajib diisi.');
                    username.focus();
                    event.preventDefault();
                    return;
                }
                if (username && username.value.trim().length < 3) {
                    alert('Username minimal 3 karakter.');
                    username.focus();
                    event.preventDefault();
                    return;
                }
                if (username && username.value.trim().length > 50) {
                    alert('Username maksimal 50 karakter.');
                    username.focus();
                    event.preventDefault();
                    return;
                }

                // Validasi Password
                if (password && password.value === '') {
                    alert('Password wajib diisi.');
                    password.focus();
                    event.preventDefault();
                    return;
                }
                if (password && password.value.length < 6) {
                    alert('Password minimal 6 karakter.');
                    password.focus();
                    event.preventDefault();
                    return;
                }
                if (password && password.value.length > 100) {
                    alert('Password maksimal 100 karakter.');
                    password.focus();
                    event.preventDefault();
                    return;
                }
            });
        }
        
    });
</script>
</body>
</html>
