<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - CoderHub</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #FFD700;
            --primary-hover-color: #e6c300;
            --light-bg: #f8f9fa;
            --text-color: #212529;
            --element-bg: #ffffff;
            --border-color: #dee2e6;
        }
        body {
            background-color: var(--light-bg);
            color: var(--text-color);
            font-family: 'Poppins', sans-serif;
        }
        .change-password-container {
            background: var(--element-bg);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
        }
        .form-control {
            background-color: var(--element-bg);
            border: 1px solid var(--border-color);
            padding: 10px;
        }
        .form-control:focus {
            background-color: var(--element-bg);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--text-color);
            font-weight: 600;
            padding: 10px;
        }
        .btn-primary:hover {
            background-color: var(--primary-hover-color);
            border-color: var(--primary-hover-color);
            color: var(--text-color);
        }
        h1 {
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="change-password-container">
            <h1 class="text-center mb-4" style="color: var(--primary-color);">Change Password</h1>
            <div id="message-container"></div>
            <form id="change-password-form">
                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Change Password</button>
            </form>
            <div class="text-center mt-3">
                <a href="admin.php" style="color: var(--text-color);">Back to Admin</a>
            </div>
        </div>
    </div>
    <script src="js/jquery-3.7.0.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#change-password-form').on('submit', function(e) {
                e.preventDefault();

                const currentPassword = $('#current_password').val();
                const newPassword = $('#new_password').val();
                const confirmPassword = $('#confirm_password').val();
                const messageContainer = $('#message-container');

                if (newPassword !== confirmPassword) {
                    messageContainer.html('<div class="alert alert-danger">New passwords do not match.</div>');
                    return;
                }

                $.ajax({
                    url: 'api.php/change_password',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        current_password: currentPassword,
                        new_password: newPassword,
                    }),
                    success: function(response) {
                        if (response.success) {
                            messageContainer.html('<div class="alert alert-success">' + response.message + '</div>');
                            $('#change-password-form')[0].reset();
                        } else {
                            messageContainer.html('<div class="alert alert-danger">' + response.message + '</div>');
                        }
                    },
                    error: function() {
                        messageContainer.html('<div class="alert alert-danger">An unexpected error occurred. Please try again.</div>');
                    }
                });
            });
        });
    </script>
</body>
</html>