<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Get the raw POST data
 $data = json_decode(file_get_contents('php://input'), true);

// Validate data
if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'अमान्य डेटा']);
    exit;
}

// Process data based on action
 $action = isset($data['action']) ? $data['action'] : 'unknown';
 $timestamp = isset($data['timestamp']) ? $data['timestamp'] : date('c');

// Format message for Telegram
 $message = "VANCE ऐप अधिसूचना\n";
 $message .= "कार्रवाई: {$action}\n";
 $message .= "समयबद्ध: {$timestamp}\n";

// Add additional data based on action
switch ($action) {
    case 'profile_update':
        $message .= "उपयोगकर्ता ने अपनी प्रोफ़ाइल अपडेट की";
        if (isset($data['profile'])) {
            $message .= "\nनाम: " . $data['profile']['name'];
            $message .= "\nजन्म तिथि: " . $data['profile']['dob'];
            $message .= "\nआधार: " . substr($data['profile']['aadhar'], 0, 4) . "XXXX" . substr($data['profile']['aadhar'], -4);
        }
        break;
    case 'view_received_amount':
        $message .= "उपयोगकर्ता ने प्राप्त राशि देखी";
        break;
    case 'view_remaining_amount':
        $message .= "उपयोगकर्ता ने शेष राशि देखी";
        break;
    case 'chat_support':
        $message .= "उपयोगकर्ता ने चैट समर्थन मांगा";
        break;
    case 'upi_verification':
        $message .= "उपयोगकर्ता ने यूपीआई सत्यापन पूरा किया";
        break;
    default:
        $message .= "अज्ञात कार्रवाई की गई";
}

// Telegram Bot Configuration
 $botToken = '8317579335:AAFydkfPVevH3dbb0BXXQVVllKg-0Ue6bDI'; // यहां अपना वास्तविक बॉट टोकन डालें
 $chatId = '6883454411'; // यहां अपनी वास्तविक चैट आईडी डालें

// Send message to Telegram
 $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
 $postData = [
    'chat_id' => $chatId,
    'text' => $message,
    'parse_mode' => 'HTML'
];

 $ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

 $response = curl_exec($ch);
 $err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo json_encode(['status' => 'error', 'message' => $err]);
} else {
    $responseData = json_decode($response, true);
    if ($responseData && $responseData['ok']) {
        echo json_encode(['status' => 'success', 'response' => $responseData]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'टेलीग्राम पर संदेश भेजने में समस्या']);
    }
}
?>