<?php

function emailExists(string $email): bool {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch() !== false;
}



function insertUser(string $firstName, string $lastName, string $email, string $phone, string $address, string $hashedPassword): bool {
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO users (first_name, last_name, email, phone, address, password)
        VALUES (:first_name, :last_name, :email, :phone, :address, :password)
    ");

    return $stmt->execute([
        ':first_name' => $firstName,
        ':last_name'  => $lastName,
        ':email'      => $email,
        ':phone'      => $phone,
        ':address'    => $address,
        ':password'   => $hashedPassword
    ]);
}


function getUserById($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, phone, address FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}




function userExists($value, $type) {
    global $pdo;
    $column = $type === "phone" ? "phone" : "email";
    $stmt = $pdo->prepare("SELECT id FROM users WHERE $column = ?");
    $stmt->execute([$value]);
    return $stmt->fetchColumn() !== false;
}



function getUserByLogin($column, $value) {
    global $pdo;

    // Ensure column is either email or phone to prevent SQL injection
    if (!in_array($column, ['email', 'phone'])) {
        throw new InvalidArgumentException("Invalid login column.");
    }

    $stmt = $pdo->prepare("SELECT id, first_name, password FROM users WHERE $column = ?");
    $stmt->execute([$value]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
