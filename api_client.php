<?php

$baseUrl = 'http://localhost:8000/api';

function register($name, $email, $password, $password_confirmation) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/auth/register', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/json',
            'content' => json_encode([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $password_confirmation
            ])
        ]
    ]));
    return json_decode($response, true);
}

function login($email, $password) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/auth/login', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/json',
            'content' => json_encode([
                'email' => $email,
                'password' => $password
            ])
        ]
    ]));
    return json_decode($response, true);
}

function getAddresses($token) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/addresses', false, stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "Authorization: Bearer $token\r\n" .
                        "Content-Type: application/json",
        ]
    ]));
    return json_decode($response, true);
}

function createAddress($token, $data) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/addresses', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Authorization: Bearer $token\r\n" .
                        "Content-Type: application/json",
            'content' => json_encode($data)
        ]
    ]));
    return json_decode($response, true);
}

function updateAddress($token, $id, $data) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/addresses/' . $id, false, stream_context_create([
        'http' => [
            'method' => 'PATCH',
            'header' => "Authorization: Bearer $token\r\n" .
                        "Content-Type: application/json",
            'content' => json_encode($data)
        ]
    ]));
    return json_decode($response, true);
}

function deleteAddress($token, $id) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/addresses/' . $id, false, stream_context_create([
        'http' => [
            'method' => 'DELETE',
            'header' => "Authorization: Bearer $token\r\n" .
                        "Content-Type: application/json",
        ]
    ]));
    return json_decode($response, true);
}

function setDefaultFrom($token, $id) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/addresses/' . $id . '/set-default-from', false, stream_context_create([
        'http' => [
            'method' => 'PATCH',
            'header' => "Authorization: Bearer $token\r\n" .
                        "Content-Type: application/json",
        ]
    ]));
    return json_decode($response, true);
}

function setDefaultTo($token, $id) {
    global $baseUrl;
    $response = file_get_contents($baseUrl . '/addresses/' . $id . '/set-default-to', false, stream_context_create([
        'http' => [
            'method' => 'PATCH',
            'header' => "Authorization: Bearer $token\r\n" .
                        "Content-Type: application/json",
        ]
    ]));
    return json_decode($response, true);
}

// --- Usage Example ---
echo "Registering user...\n";
$registerResult = register('Test User', 'test@example.com', 'password', 'password');
print_r($registerResult);
$token = $registerResult['access_token'] ?? null;

if ($token) {
    echo "\nLogged in. Token: " . $token . "\n";

    echo "\nCreating address...\n";
    $addressData = [
        'title' => 'Home',
        'name' => 'John Doe',
        'number' => '1234567890',
        'address_line_1' => '123 Main St',
        'pincode' => '12345',
        'city' => 'Anytown',
        'state' => 'Anystate',
        'country' => 'USA'
    ];
    $newAddress = createAddress($token, $addressData);
    print_r($newAddress);
    $addressId = $newAddress['id'] ?? null;

    if ($addressId) {
        echo "\nUpdating address...\n";
        $updateData = [
            'title' => 'Home Updated',
            'address_line_2' => 'Apt 101'
        ];
        $updatedAddress = updateAddress($token, $addressId, $updateData);
        print_r($updatedAddress);

        echo "\nSetting as default from...\n";
        $defaultFromResult = setDefaultFrom($token, $addressId);
        print_r($defaultFromResult);

        echo "\nSetting as default to...\n";
        $defaultToResult = setDefaultTo($token, $addressId);
        print_r($defaultToResult);

        echo "\nGetting all addresses...\n";
        $addresses = getAddresses($token);
        print_r($addresses);

        echo "\nDeleting address...\n";
        $deleteResult = deleteAddress($token, $addressId);
        print_r($deleteResult);
    } else {
        echo "Failed to create address.\n";
    }

    echo "\nLogging out...\n";
    $logoutResult = login('test@example.com', 'password'); // Re-login to get a new token for logout
    $logoutResult = file_get_contents($baseUrl . '/auth/logout', false, stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Authorization: Bearer " . ($logoutResult['access_token'] ?? '') . "\r\n" .
                        "Content-Type: application/json",
        ]
    ]));
    print_r(json_decode($logoutResult, true));

} else {
    echo "Registration failed.\n";
}

?>
