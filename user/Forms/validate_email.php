<?php
header('Content-Type: application/json'); // Ensure JSON response
$apiKey = "194eb48b438647f3bde01eb0425cd244"; // Replace with your Abstract API key

// Check if the request method is POST and email parameter is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    $apiUrl = "https://emailvalidation.abstractapi.com/v1/?api_key=$apiKey&email=" . urlencode($email);

    try {
        $response = @file_get_contents($apiUrl);

        if ($response === FALSE) {
            // If the API call fails, return invalid deliverability status
            echo json_encode([
                'is_valid_format' => true,
                'deliverability' => "INVALID", // Treat as invalid if API fails
                'is_disposable_email' => false,
                'error' => "API call failed"
            ]);
            exit;
        }

        $emailData = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // Handle invalid JSON from API
            echo json_encode([
                'is_valid_format' => true,
                'deliverability' => "INVALID", // Treat as invalid if JSON is invalid
                'is_disposable_email' => false,
                'error' => "Invalid JSON from API"
            ]);
            exit;
        }

        // Return only DELIVERABLE or INVALID based on API data
        echo json_encode([
            'is_valid_format' => true, // Always valid format
            'deliverability' => ($emailData['deliverability'] === 'DELIVERABLE') ? 'DELIVERABLE' : 'INVALID',
            'is_disposable_email' => $emailData['is_disposable_email']['value'] ?? false
        ]);
    } catch (Exception $e) {
        // Return error response if exception occurs
        echo json_encode([
            'is_valid_format' => true,
            'deliverability' => "INVALID", // Treat as invalid if exception occurs
            'is_disposable_email' => false,
            'error' => $e->getMessage()
        ]);
    }
} else {
    // Log the error in case of an invalid request
    error_log("Invalid request: " . json_encode($_POST));
    echo json_encode(["error" => "Invalid request"]);
}
?>
