<?php
// API untuk sync data dari SIMHC
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../../config/db.php';

// Cek apakah server SIMHC bisa diakses
$simhcAvailable = false;
$testUrl = 'https://simhc.inalum.id';
$testCh = curl_init();
curl_setopt($testCh, CURLOPT_URL, $testUrl);
curl_setopt($testCh, CURLOPT_RETURNTRANSFER, true);
curl_setopt($testCh, CURLOPT_TIMEOUT, 5);
curl_setopt($testCh, CURLOPT_CONNECTTIMEOUT, 3);
curl_setopt($testCh, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($testCh, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($testCh, CURLOPT_NOBODY, true);
curl_setopt($testCh, CURLOPT_FOLLOWLOCATION, false);

$testResponse = curl_exec($testCh);
$testError = curl_error($testCh);
$testHttpCode = curl_getinfo($testCh, CURLINFO_HTTP_CODE);
curl_close($testCh);

if (!$testError && $testHttpCode > 0) {
    $simhcAvailable = true;
}

if (!$simhcAvailable) {
    // Log error untuk debugging
    error_log("SIMHC server unavailable: " . ($testError ?: 'No error but HTTP code: ' . $testHttpCode));
    
    // Return error yang informatif tanpa crash
    echo json_encode([
        'success' => false,
        'message' => 'Server SIMHC sedang tidak dapat diakses. Silakan coba lagi nanti.',
        'error_type' => 'server_unavailable',
        'suggestion' => 'Server SIMHC mungkin sedang maintenance atau tidak aktif',
        'debug_info' => [
            'test_error' => $testError,
            'http_code' => $testHttpCode,
            'url' => $testUrl
        ]
    ]);
    exit;
}

try {
    
    // Data dari SIMHC API
    $url = 'https://simhc.inalum.id/api/key/sit';
    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
        'x-api-key: E2B51FA791BB86A7F950F8EA3EBB3D7387CF256C21B6A965E0F156086E0D42FF'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 120);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'WebStationery/1.0');
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        // Handle specific CURL errors
        if (strpos($error, 'Could not resolve host') !== false) {
            throw new Exception('Server SIMHC tidak dapat diakses. Periksa koneksi internet atau hubungi administrator.');
        } elseif (strpos($error, 'Connection timed out') !== false) {
            throw new Exception('Koneksi ke server SIMHC timeout. Silakan coba lagi.');
        } else {
            throw new Exception('CURL Error: ' . $error);
        }
    }
    
    if ($httpCode !== 200) {
        throw new Exception('HTTP Error: ' . $httpCode);
    }
    
    $data = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON Decode Error: ' . json_last_error_msg());
    }
    
    // Extract users from response
    $users = [];
    if (isset($data['data']) && is_array($data['data'])) {
        $users = $data['data'];
    } else {
        $users = $data;
    }
    
    if (empty($users)) {
        throw new Exception('No user data found in SIMHC response');
    }
    
    // Update seksi untuk users yang ada
    $updatedCount = 0;
    $seksiMap = [];
    
    // Buat mapping seksi dari data SIMHC
    foreach ($users as $userData) {
        $nik = trim($userData['nik'] ?? '');
        $nama = trim($userData['nama'] ?? '');
        $departemen = trim($userData['departemen'] ?? '');
        $divisi = trim($userData['divisi'] ?? '');
        $grup = trim($userData['grup'] ?? '');
        $direktorat = trim($userData['direktorat'] ?? '');
        $seksi = trim($userData['seksi'] ?? '');
        
        if (!empty($nik) && !empty($nama)) {
            // Tentukan seksi yang BENAR dari data SIMHC
            $finalSeksi = '';
            if (!empty($seksi) && $seksi !== '-') {
                $finalSeksi = $seksi;
            } elseif (!empty($departemen) && $departemen !== '-') {
                $finalSeksi = $departemen;
            } elseif (!empty($divisi) && $divisi !== '-') {
                $finalSeksi = $divisi;
            } elseif (!empty($grup) && $grup !== '-') {
                $finalSeksi = $grup;
            } elseif (!empty($direktorat) && $direktorat !== '-') {
                $finalSeksi = $direktorat;
            } else {
                $finalSeksi = 'Unknown';
            }
            
            $seksiMap[$nik] = $finalSeksi;
        }
    }
    
    // Update seksi di database
    foreach ($seksiMap as $nik => $seksi) {
        $stmt = $pdo->prepare("UPDATE users SET seksi = ? WHERE email = ?");
        $stmt->execute([$seksi, 'nik_' . $nik]);
        if ($stmt->rowCount() > 0) {
            $updatedCount++;
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Sync berhasil',
        'updated_count' => $updatedCount,
        'total_users' => count($users)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
