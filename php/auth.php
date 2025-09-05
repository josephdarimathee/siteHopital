<?php
session_start();
include("config.php");

// Connexion
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = isset($_POST['email']) ? mysqli_real_escape_string($con, $_POST['email']) : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($con, $_POST['password']) : '';
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs']);
        exit;
    }
    $result = mysqli_query($con, "SELECT * FROM usersAlls WHERE email='$email'");
    if (!$result) {
        echo json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données']);
        exit;
    }
    if ($row = mysqli_fetch_assoc($result)) {
        if ($password === $row['Password']) {
            $_SESSION['user_id'] = $row['Id'];
            $_SESSION['user_name'] = $row['Name'];
            echo json_encode(['success' => true, 'Name' => $row['Name']]);
            exit;
        }
    }
    echo json_encode(['success' => false, 'message' => 'Identifiants invalides']);
    exit;
}

// Inscription
if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $check = mysqli_query($con, "SELECT id FROM usersAlls WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Email déjà utilisé']);
        exit;
    }
    $insert = mysqli_query($con, "INSERT INTO usersAlls (name, email, password) VALUES ('$name', '$email', '$password')");
    if ($insert) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'inscription']);
    }
    exit;
}

// Déconnexion
if (isset($_POST['action']) && $_POST['action'] === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

// Connexion administrateur (table 'admins')
if (isset($_POST['action']) && $_POST['action'] === 'login_admin') {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = isset($_POST['password']) ? mysqli_real_escape_string($con, $_POST['password']) : '';
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs']);
        exit;
    }
    $result = mysqli_query($con, "SELECT * FROM admine WHERE email='$email' LIMIT 1");
    if ($row = mysqli_fetch_assoc($result)) {
        if (isset($row['password']) && $password === $row['password']) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_email'] = $row['email'];
            echo json_encode(['success' => true, 'redirect' => '../Admin.php']);
            exit;
        }
    }
    echo json_encode(['success' => false, 'message' => 'Identifiants administrateur invalides']);
    exit;
}

// Déconnexion admin
if (isset($_POST['action']) && $_POST['action'] === 'logout_admin') {
    session_destroy();
    header('Location: ../index.php');
    exit;
}
