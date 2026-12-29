<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php";

define("SESSION_TIMEOUT", 15 * 60); // 15 minutes

// Check login status and expire inactive sessions.
function check_session_timeout() {
    if (!isset($_SESSION["user_id"])) {
        return false;
    }

    if (isset($_SESSION["last_activity"]) &&
        (time() - $_SESSION["last_activity"]) > SESSION_TIMEOUT) {
        logout_user();
        return false;
    }

    $_SESSION["last_activity"] = time();
    return true;
}

// Register a normal user.
function register_user($conn, $username, $password) {
    $username = trim($username);

    if ($username === "" || strlen($username) < 3) {
        return [
            "success" => false,
            "message" => "Username must be at least 3 characters."
        ];
    }

    if (strlen($password) < 8) {
        return [
            "success" => false,
            "message" => "Password must be at least 8 characters."
        ];
    }

    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $check->close();
        return [
            "success" => false,
            "message" => "That username is already registered."
        ];
    }
    $check->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Public registration cannot assign the admin role.
    $stmt = $conn->prepare(
        "INSERT INTO users (username, password, role)
         VALUES (?, ?, 'user')"
    );
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        $stmt->close();
        return [
            "success" => true,
            "message" => "Registration successful. You can now log in."
        ];
    }

    $stmt->close();
    return [
        "success" => false,
        "message" => "Registration failed. Please try again."
    ];
}

// Authenticate a user and start a session.
function login_user($conn, $username, $password, $remember) {
    $username = trim($username);

    $stmt = $conn->prepare(
        "SELECT id, username, password, role
         FROM users WHERE username = ?"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($password, $user["password"])) {
        return [
            "success" => false,
            "message" => "Invalid username or password."
        ];
    }

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"] = $user["role"];
    $_SESSION["last_activity"] = time();

    // Remember only the username, not the password.
    $cookie_options = [
        "expires" => $remember ? time() + (30 * 24 * 60 * 60) : time() - 3600,
        "path" => "/",
        "secure" => isset($_SERVER["HTTPS"]) &&
                    $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ];

    if ($remember) {
        setcookie("remembered_username", $user["username"], $cookie_options);
    } else {
        setcookie("remembered_username", "", $cookie_options);
    }

    return [
        "success" => true,
        "message" => "Login successful."
    ];
}

// Destroy the current session.
function logout_user() {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(session_name(), "", [
            "expires" => time() - 42000,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => "Lax"
        ]);
    }

    session_destroy();
}

// Require a logged-in user.
function require_login() {
    if (!check_session_timeout()) {
        header("Location: login.html");
        exit;
    }
}

// Require the administrator role.
function require_admin() {
    require_login();

    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
        http_response_code(403);
        exit("Access denied. Admins only.");
    }
}

// Process AJAX registration and login requests.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    header("Content-Type: application/json; charset=UTF-8");

    $action = $_POST["action"];
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($action === "register") {
        echo json_encode(register_user($conn, $username, $password));
        exit;
    }

    if ($action === "login") {
        $remember = isset($_POST["remember"]) &&
                    $_POST["remember"] === "1";

        $response = login_user($conn, $username, $password, $remember);

        if ($response["success"]) {
            $response["redirect"] = "dashboard.php";
        }

        echo json_encode($response);
        exit;
    }

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit;
}
?>
