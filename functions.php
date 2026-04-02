<?php
function checkLogin($inputs)
{
    global $pdo;
    $query = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $query->bindParam(':email', $inputs['email']);

    $query->execute();
    $users = $query->fetchAll(PDO::FETCH_ASSOC);

    if (count($users) === 0) {
        return 'FAILURE';
    } else {
        $user = $users[0];

        if (password_verify($inputs['password'], $user['password'])) {
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            return $user['role'];
        } else {
            return 'FAILURE';
        }
    }
}

function isLoggedIn(): bool
{
    if (isset($_SESSION['email']) && !empty($_SESSION['email'])) {
        return true;
    } else {
        return false;
    }
}

?>