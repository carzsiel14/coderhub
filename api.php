<?php
/**
 * CoderHub REST API
 * Handles all API endpoints for the application
 */

// Set headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Clean output buffer
ob_clean();

// Load configuration and dependencies
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Verify database connection
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection not available']);
    exit();
}

$request_method = $_SERVER["REQUEST_METHOD"];
$path_info = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/';
$uri = explode('/', $path_info);

// endpoint mapping
$endpoint = isset($uri[1]) ? $uri[1] : '';
$id = isset($uri[2]) ? $uri[2] : null;

function sendEmailNotification($subject, $body, $to = null) {
    // Ensure SMTP credentials are configured before attempting to send
    if (empty(MAIL_USERNAME) || empty(MAIL_PASSWORD)) {
        error_log('SMTP credentials not configured: MAIL_USERNAME or MAIL_PASSWORD is empty.');
        return false;
    }

    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;

        // Respect MAIL_ENCRYPTION config (ssl or tls)
        if (defined('MAIL_ENCRYPTION') && strtolower(MAIL_ENCRYPTION) === 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        }
        $mail->Port       = MAIL_PORT;

        // Enable debug output to error log when in debug mode
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            $mail->SMTPDebug = 2; // Client + server messages
            $mail->Debugoutput = 'error_log';
        }

        // Recipients
        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $recipient = $to ?: ADMIN_EMAIL;
        $mail->addAddress($recipient);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        error_log('Email notification sent for: ' . $subject);
        return true;
    } catch (Exception $e) {
        // Log both PHPMailer ErrorInfo and exception message for better debugging
        error_log("Email notification could not be sent. PHPMailer ErrorInfo: {$mail->ErrorInfo}");
        error_log('PHPMailer Exception: ' . $e->getMessage());
        return false;
    }
}


switch ($endpoint) {
    case 'job_experiences':
        handle_job_experiences($request_method, $id);
        break;
    case 'portfolio':
        handle_portfolio($request_method, $id);
        break;
    case 'clients':
        handle_clients($request_method, $id);
        break;
    case 'change_password':
        handle_change_password($request_method);
        break;
    case 'messages':
        handle_messages($request_method, $id, $conn);
        break;
    case 'commissions':
        handle_commissions($request_method, $id, $conn);
        break;
    case 'projects':
        handle_projects($request_method, $id, $conn);
        break;
    case 'send_reply':
        handle_send_reply($request_method, $conn);
        break;
    case 'mail_status':
        handle_mail_status($request_method);
        break;
    default:
        // check if the request is for the root of the api
        if ($endpoint === '') {
            echo json_encode(['message' => 'Welcome to the CoderHub API']);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Endpoint not found']);
        }
        break;
}

function handle_messages($request_method, $id, $conn) {
    switch ($request_method) {
        case 'GET':
            try {
                $stmt = $conn->prepare("SELECT id, name, email, message, timestamp, is_read FROM messages ORDER BY timestamp DESC");
                $stmt->execute();
                $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($messages);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'POST':
            $request_data = json_decode(file_get_contents('php://input'), true);
            if (!isset($request_data['name'], $request_data['email'], $request_data['message'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields']);
                return;
            }
            try {
                $stmt = $conn->prepare("INSERT INTO messages (name, email, message, timestamp, is_read) VALUES (:name, :email, :message, NOW(), 0)");
                $stmt->bindParam(':name', $request_data['name']);
                $stmt->bindParam(':email', $request_data['email']);
                $stmt->bindParam(':message', $request_data['message']);
                $stmt->execute();
                $lastId = $conn->lastInsertId();

                sendEmailNotification(
                    'New Message Received on CoderHub',
                    "You have received a new message from <b>{$request_data['name']}</b> ({$request_data['email']}):<br><br>" .
                    "<b>Message:</b><br>" . nl2br(htmlspecialchars($request_data['message'])) . "<br><br>" .
                    "Login to your admin panel to view and reply."
                );

                http_response_code(201);
                echo json_encode(['id' => $lastId, 'name' => $request_data['name'], 'email' => $request_data['email'], 'message' => $request_data['message'], 'timestamp' => date('Y-m-d H:i:s'), 'is_read' => 0]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Message ID is required for update']);
                return;
            }
            $request_data = json_decode(file_get_contents('php://input'), true);
            if (!isset($request_data['is_read'])) {
                http_response_code(400);
                echo json_encode(['error' => 'is_read status is required']);
                return;
            }
            try {
                $stmt = $conn->prepare("UPDATE messages SET is_read = :is_read WHERE id = :id");
                $stmt->bindParam(':is_read', $request_data['is_read']);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    echo json_encode(['message' => 'Message status updated successfully']);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Message not found or no changes made']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function handle_projects($request_method, $id, $conn) {
    // Projects are approved commissions
    if ($request_method !== 'GET') {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        return;
    }

    // If the is_approved column doesn't exist yet, return an empty list
    try {
        $colCheck = $conn->prepare("SHOW COLUMNS FROM commissions LIKE 'is_approved'");
        $colCheck->execute();
        if ($colCheck->rowCount() === 0) {
            echo json_encode([]);
            return;
        }

        // Check if project_status column exists so we can include it
        $statusColCheck = $conn->prepare("SHOW COLUMNS FROM commissions LIKE 'project_status'");
        $statusColCheck->execute();
        $hasStatus = $statusColCheck->rowCount() > 0;

        if ($hasStatus) {
            $stmt = $conn->prepare("SELECT id, name, email, project_title, project_description, price, timestamp, COALESCE(project_status,'pending') as project_status FROM commissions WHERE COALESCE(is_approved,0) = 1 ORDER BY timestamp DESC");
        } else {
            $stmt = $conn->prepare("SELECT id, name, email, project_title, project_description, price, timestamp, 'pending' as project_status FROM commissions WHERE COALESCE(is_approved,0) = 1 ORDER BY timestamp DESC");
        }
        $stmt->execute();
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($projects);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }

    // Support status updates via POST to /projects/update_status
    if ($request_method === 'POST' && $id === 'update_status') {
        $request_data = json_decode(file_get_contents('php://input'), true);
        if (!isset($request_data['id'], $request_data['status'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields (id, status)']);
            return;
        }
        $projectId = $request_data['id'];
        $status = $request_data['status'];
        try {
            // Ensure project_status column exists
            $statusColCheck = $conn->prepare("SHOW COLUMNS FROM commissions LIKE 'project_status'");
            $statusColCheck->execute();
            if ($statusColCheck->rowCount() === 0) {
                $conn->exec("ALTER TABLE commissions ADD COLUMN project_status VARCHAR(64) NOT NULL DEFAULT 'pending'");
            }

            $update = $conn->prepare("UPDATE commissions SET project_status = :status WHERE id = :id");
            $update->bindParam(':status', $status);
            $update->bindParam(':id', $projectId);
            $update->execute();

            // Fetch commission details to notify client
            $stmt = $conn->prepare("SELECT id, name, email, project_title, project_description, price, project_status FROM commissions WHERE id = :id");
            $stmt->bindParam(':id', $projectId);
            $stmt->execute();
            $commission = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($commission) {
                $subject = 'Update on your project: ' . $commission['project_title'];
                $body = "Hello " . htmlspecialchars($commission['name']) . ",<br><br>Your project <b>" . htmlspecialchars($commission['project_title']) . "</b> status has been updated to <b>" . htmlspecialchars($commission['project_status']) . "</b>.<br><br>Message from us: " . (isset($request_data['note']) ? nl2br(htmlspecialchars($request_data['note'])) : 'No additional notes.') . "<br><br>Thank you,<br>" . MAIL_FROM_NAME;
                sendEmailNotification($subject, $body, $commission['email']);
                echo json_encode(['success' => true, 'message' => 'Project status updated and client notified']);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Commission not found']);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        return;
    }
}

function handle_commissions($request_method, $id, $conn) {
    switch ($request_method) {
        case 'GET':
            try {
                // If the is_approved column doesn't exist yet, avoid referencing it
                $colCheck = $conn->prepare("SHOW COLUMNS FROM commissions LIKE 'is_approved'");
                $colCheck->execute();
                $hasIsApproved = $colCheck->rowCount() > 0;

                // Allow optional filtering by email: /api.php/commissions?email=someone@example.com
                if (isset($_GET['email']) && filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) {
                    if ($hasIsApproved) {
                        $sql = "SELECT id, name, email, project_title, project_description, price, timestamp, is_read, COALESCE(is_approved,0) as is_approved FROM commissions WHERE email = :email ORDER BY timestamp DESC";
                    } else {
                        $sql = "SELECT id, name, email, project_title, project_description, price, timestamp, is_read, 0 as is_approved FROM commissions WHERE email = :email ORDER BY timestamp DESC";
                    }
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':email', $_GET['email']);
                } else {
                    if ($hasIsApproved) {
                        $sql = "SELECT id, name, email, project_title, project_description, price, timestamp, is_read, COALESCE(is_approved,0) as is_approved FROM commissions ORDER BY timestamp DESC";
                    } else {
                        $sql = "SELECT id, name, email, project_title, project_description, price, timestamp, is_read, 0 as is_approved FROM commissions ORDER BY timestamp DESC";
                    }
                    $stmt = $conn->prepare($sql);
                }
                $stmt->execute();
                $commissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($commissions);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'POST':
            $request_data = json_decode(file_get_contents('php://input'), true);
            // Special action: approve via POST to /api.php/commissions/approve
            if ($id === 'approve') {
                if (!isset($request_data['id'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Commission ID is required to approve']);
                    return;
                }
                $commissionId = $request_data['id'];
                try {
                    // Try to set is_approved; if column missing, add it
                    try {
                        $update = $conn->prepare("UPDATE commissions SET is_approved = 1 WHERE id = :id");
                        $update->bindParam(':id', $commissionId);
                        $update->execute();
                    } catch (PDOException $inner) {
                        // Attempt to add column and retry
                        $conn->exec("ALTER TABLE commissions ADD COLUMN is_approved TINYINT(1) NOT NULL DEFAULT 0");
                        $update = $conn->prepare("UPDATE commissions SET is_approved = 1 WHERE id = :id");
                        $update->bindParam(':id', $commissionId);
                        $update->execute();
                    }

                    // Fetch commission details
                    $stmt = $conn->prepare("SELECT id, name, email, project_title, project_description, price FROM commissions WHERE id = :id");
                    $stmt->bindParam(':id', $commissionId);
                    $stmt->execute();
                    $commission = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($commission) {
                        // Send approval email to client
                        $subject = 'Your commission has been approved';
                        $body = "Hello " . htmlspecialchars($commission['name']) . ",<br><br>Your commission request titled <b>" . htmlspecialchars($commission['project_title']) . "</b> has been approved. We will contact you with next steps.<br><br>Thank you,<br>" . MAIL_FROM_NAME;
                        sendEmailNotification($subject, $body, $commission['email']);
                        echo json_encode(['success' => true, 'message' => 'Commission approved and client notified']);
                    } else {
                        http_response_code(404);
                        echo json_encode(['error' => 'Commission not found']);
                    }
                } catch (PDOException $e) {
                    http_response_code(500);
                    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
                }
                return;
            }
            if (!isset($request_data['name'], $request_data['email'], $request_data['project_title'], $request_data['project_description'], $request_data['price'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields']);
                return;
            }
            try {
                $stmt = $conn->prepare("INSERT INTO commissions (name, email, project_title, project_description, price, timestamp, is_read) VALUES (:name, :email, :project_title, :project_description, :price, NOW(), 0)");
                $stmt->bindParam(':name', $request_data['name']);
                $stmt->bindParam(':email', $request_data['email']);
                $stmt->bindParam(':project_title', $request_data['project_title']);
                $stmt->bindParam(':project_description', $request_data['project_description']);
                $stmt->bindParam(':price', $request_data['price']);
                $stmt->execute();
                $lastId = $conn->lastInsertId();

                sendEmailNotification(
                    'New Commission Request on CoderHub',
                    "You have received a new commission request from <b>{$request_data['name']}</b> ({$request_data['email']}):<br><br>" .
                    "<b>Project Title:</b> {$request_data['project_title']}<br>" .
                    "<b>Project Description:</b><br>" . nl2br(htmlspecialchars($request_data['project_description'])) . "<br>" .
                    "<b>Offered Price:</b> $" . number_format($request_data['price'], 2) . "<br><br>" .
                    "Login to your admin panel to view and respond."
                );

                http_response_code(201);
                echo json_encode(['id' => $lastId, 'name' => $request_data['name'], 'email' => $request_data['email'], 'project_title' => $request_data['project_title'], 'project_description' => $request_data['project_description'], 'price' => $request_data['price'], 'timestamp' => date('Y-m-d H:i:s'), 'is_read' => 0]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Commission ID is required for update']);
                return;
            }
            $request_data = json_decode(file_get_contents('php://input'), true);
            if (!isset($request_data['is_read'])) {
                http_response_code(400);
                echo json_encode(['error' => 'is_read status is required']);
                return;
            }
            try {
                $stmt = $conn->prepare("UPDATE commissions SET is_read = :is_read WHERE id = :id");
                $stmt->bindParam(':is_read', $request_data['is_read']);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    echo json_encode(['message' => 'Commission status updated successfully']);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Commission not found or no changes made']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}


function handle_change_password($request_method) {
    session_start();
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    if ($request_method === 'POST') {
        global $conn; // Access the global PDO connection
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['current_password']) || !isset($data['new_password'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            return;
        }

        try {
            $stmt = $conn->prepare("SELECT password FROM users WHERE username = :username");
            $stmt->bindParam(':username', $_SESSION['username']); // Assuming username is stored in session
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($data['current_password'], $user['password'])) {
                $new_password_hash = password_hash($data['new_password'], PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET password = :password WHERE username = :username");
                $update_stmt->bindParam(':password', $new_password_hash);
                $update_stmt->bindParam(':username', $_SESSION['username']);
                $update_stmt->execute();
                echo json_encode(['success' => true, 'message' => 'Password changed successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Incorrect current password.']);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
}

function handle_job_experiences($request_method, $id) {
    // This function will also need to be refactored to use MySQL.
    // For now, it's left as is for subsequent steps.
    global $conn; // Access the global PDO connection
    switch ($request_method) {
        case 'GET':
            try {
                $stmt = $conn->prepare("SELECT id, company, position, duration, description FROM job_experiences ORDER BY id DESC");
                $stmt->execute();
                $experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($experiences);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'POST':
            $request_data = json_decode(file_get_contents('php://input'), true);
            if (!isset($request_data['company'], $request_data['position'], $request_data['duration'], $request_data['description'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields']);
                return;
            }
            try {
                $stmt = $conn->prepare("INSERT INTO job_experiences (company, position, duration, description) VALUES (:company, :position, :duration, :description)");
                $stmt->bindParam(':company', $request_data['company']);
                $stmt->bindParam(':position', $request_data['position']);
                $stmt->bindParam(':duration', $request_data['duration']);
                $stmt->bindParam(':description', $request_data['description']);
                $stmt->execute();
                $lastId = $conn->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $lastId, 'company' => $request_data['company'], 'position' => $request_data['position'], 'duration' => $request_data['duration'], 'description' => $request_data['description']]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Job experience ID is required']);
                return;
            }
            $request_data = json_decode(file_get_contents('php://input'), true);
            if (!isset($request_data['company'], $request_data['position'], $request_data['duration'], $request_data['description'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields']);
                return;
            }
            try {
                $stmt = $conn->prepare("UPDATE job_experiences SET company = :company, position = :position, duration = :duration, description = :description WHERE id = :id");
                $stmt->bindParam(':company', $request_data['company']);
                $stmt->bindParam(':position', $request_data['position']);
                $stmt->bindParam(':duration', $request_data['duration']);
                $stmt->bindParam(':description', $request_data['description']);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    echo json_encode(['message' => 'Job experience updated successfully']);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Job experience not found or no changes made']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Job experience ID is required']);
                return;
            }
            try {
                $stmt = $conn->prepare("DELETE FROM job_experiences WHERE id = :id");
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    http_response_code(204); // No Content
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Job experience not found']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function handle_portfolio($request_method, $id) {
    // This function will also need to be refactored to use MySQL.
    // For now, it's left as is for subsequent steps.
    global $conn; // Access the global PDO connection
    switch ($request_method) {
        case 'GET':
            try {
                $stmt = $conn->prepare("SELECT id, title, description, image, url FROM portfolio ORDER BY id DESC");
                $stmt->execute();
                $portfolio = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($portfolio);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'POST':
            $request_data = $_POST; // For form data, including file uploads
            $file_upload = false;
            $image_path = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $target_dir = "uploads/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $image_name = uniqid() . '_' . basename($_FILES["image"]["name"]);
                $target_file = $target_dir . $image_name;
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_path = $target_file;
                    $file_upload = true;
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'Failed to upload image.']);
                    return;
                }
            }

            if (isset($request_data['_method']) && $request_data['_method'] === 'PUT') {
                // Handle PUT for portfolio (update)
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Portfolio ID is required for update']);
                    return;
                }

                try {
                    $sql = "UPDATE portfolio SET title = :title, description = :description, url = :url";
                    if ($image_path) {
                        $sql .= ", image = :image";
                    }
                    $sql .= " WHERE id = :id";
                    $stmt = $conn->prepare($sql);

                    $stmt->bindParam(':title', $request_data['title']);
                    $stmt->bindParam(':description', $request_data['description']);
                    $stmt->bindParam(':url', $request_data['url']);
                    if ($image_path) {
                        $stmt->bindParam(':image', $image_path);
                    }
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();

                    if ($stmt->rowCount() > 0) {
                        echo json_encode(['message' => 'Portfolio item updated successfully', 'image_path' => $image_path]);
                    } else {
                        http_response_code(404);
                        echo json_encode(['error' => 'Portfolio item not found or no changes made']);
                    }
                } catch (PDOException $e) {
                    http_response_code(500);
                    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
                }
            } else {
                // Handle POST for portfolio (create)
                if (!isset($request_data['title'], $request_data['description'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Missing required fields']);
                    return;
                }

                try {
                    $stmt = $conn->prepare("INSERT INTO portfolio (title, description, image, url) VALUES (:title, :description, :image, :url)");
                    $stmt->bindParam(':title', $request_data['title']);
                    $stmt->bindParam(':description', $request_data['description']);
                    $stmt->bindParam(':image', $image_path);
                    $stmt->bindParam(':url', $request_data['url']);
                    $stmt->execute();
                    $lastId = $conn->lastInsertId();
                    http_response_code(201);
                    echo json_encode(['id' => $lastId, 'title' => $request_data['title'], 'description' => $request_data['description'], 'image' => $image_path, 'url' => $request_data['url']]);
                } catch (PDOException $e) {
                    http_response_code(500);
                    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
                }
            }
            break;
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Portfolio ID is required']);
                return;
            }
            try {
                // Optional: Delete image file from server
                $stmt_select = $conn->prepare("SELECT image FROM portfolio WHERE id = :id");
                $stmt_select->bindParam(':id', $id);
                $stmt_select->execute();
                $item = $stmt_select->fetch(PDO::FETCH_ASSOC);
                if ($item && $item['image'] && file_exists($item['image'])) {
                    unlink($item['image']);
                }

                $stmt = $conn->prepare("DELETE FROM portfolio WHERE id = :id");
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    http_response_code(204); // No Content
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Portfolio item not found']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function handle_clients($request_method, $id) {
    global $conn;
    switch ($request_method) {
        case 'GET':
            try {
                $stmt = $conn->prepare("SELECT id, name, email, phone, notes FROM clients ORDER BY id DESC");
                $stmt->execute();
                $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($clients);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'POST':
            $request_data = json_decode(file_get_contents('php://input'), true);
            if (!isset($request_data['name'], $request_data['email'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields (name, email)']);
                return;
            }
            try {
                $stmt = $conn->prepare("INSERT INTO clients (name, email, phone, notes) VALUES (:name, :email, :phone, :notes)");
                $stmt->bindParam(':name', $request_data['name']);
                $stmt->bindParam(':email', $request_data['email']);
                $stmt->bindParam(':phone', $request_data['phone'] ?? null);
                $stmt->bindParam(':notes', $request_data['notes'] ?? null);
                $stmt->execute();
                $lastId = $conn->lastInsertId();
                http_response_code(201);
                echo json_encode(['id' => $lastId, 'name' => $request_data['name'], 'email' => $request_data['email'], 'phone' => $request_data['phone'] ?? null, 'notes' => $request_data['notes'] ?? null]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Client ID is required']);
                return;
            }
            $request_data = json_decode(file_get_contents('php://input'), true);
            if (!isset($request_data['name'], $request_data['email'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields']);
                return;
            }
            try {
                $stmt = $conn->prepare("UPDATE clients SET name = :name, email = :email, phone = :phone, notes = :notes WHERE id = :id");
                $stmt->bindParam(':name', $request_data['name']);
                $stmt->bindParam(':email', $request_data['email']);
                $stmt->bindParam(':phone', $request_data['phone'] ?? null);
                $stmt->bindParam(':notes', $request_data['notes'] ?? null);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    echo json_encode(['message' => 'Client updated successfully']);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Client not found or no changes made']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'Client ID is required']);
                return;
            }
            try {
                $stmt = $conn->prepare("DELETE FROM clients WHERE id = :id");
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    http_response_code(204); // No Content
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Client not found']);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function handle_send_reply($request_method, $conn) {
    if ($request_method === 'POST') {
        $request_data = json_decode(file_get_contents('php://input'), true);
        if (!isset($request_data['recipient_email'], $request_data['subject'], $request_data['body'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields (recipient_email, subject, body)']);
            return;
        }

        $recipient_email = $request_data['recipient_email'];
        $subject = $request_data['subject'];
        $body = $request_data['body'];

        // Quick config validation to give clearer feedback to UI if mail not configured
        if (empty(MAIL_USERNAME) || empty(MAIL_PASSWORD)) {
            error_log('Attempt to send reply but SMTP credentials are missing.');
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'SMTP credentials are not configured. Please set MAIL_USERNAME and MAIL_PASSWORD environment variables.']);
            return;
        }

        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = MAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;
            if (defined('MAIL_ENCRYPTION') && strtolower(MAIL_ENCRYPTION) === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }
            $mail->Port       = MAIL_PORT;

            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                $mail->SMTPDebug = 2;
                $mail->Debugoutput = 'error_log';
            }

            //Recipients
            $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
            $mail->addAddress($recipient_email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Email sent successfully']);
        } catch (Exception $e) {
            // Log detailed error server-side
            error_log('PHPMailer ErrorInfo: ' . $mail->ErrorInfo);
            error_log('PHPMailer Exception: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Email could not be sent. Check server logs for PHPMailer debug output.']);
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
}

function handle_mail_status($request_method) {
    if ($request_method !== 'GET') {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        return;
    }

    // Report current mail-related configuration (do not reveal passwords)
    $maskedUsername = MAIL_USERNAME;
    if (!empty($maskedUsername) && strlen($maskedUsername) > 3) {
        $maskedUsername = substr($maskedUsername, 0, 1) . str_repeat('*', max(0, strlen($maskedUsername) - 3)) . substr($maskedUsername, -2);
    }

    $mailConfigured = !empty(MAIL_USERNAME) && !empty(MAIL_PASSWORD);

    echo json_encode([
        'mail_host' => MAIL_HOST,
        'mail_port' => MAIL_PORT,
        'mail_encryption' => MAIL_ENCRYPTION,
        'mail_from_address' => MAIL_FROM_ADDRESS,
        'mail_from_name' => MAIL_FROM_NAME,
        'mail_username_masked' => $maskedUsername,
        'admin_email' => ADMIN_EMAIL,
        'debug_mode' => defined('DEBUG_MODE') ? (bool)DEBUG_MODE : false,
        'mail_configured' => (bool)$mailConfigured
    ]);
}