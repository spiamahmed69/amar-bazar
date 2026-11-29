<?php
// Upload an image file to ImgBB and return the public URL, or an error string.
function imgbb_upload($tmp_path, $name = '') {
    $key = defined('IMGBB_API_KEY') ? IMGBB_API_KEY : '';
    if ($key === '') return ['ok' => false, 'error' => 'ImgBB API key এখনো বসানো হয়নি।'];
    if (!is_uploaded_file($tmp_path) && !file_exists($tmp_path)) return ['ok' => false, 'error' => 'ফাইল পাওয়া যায়নি।'];
    $ch = curl_init('https://api.imgbb.com/1/upload?key=' . urlencode($key));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => ['image' => new CURLFile($tmp_path), 'name' => $name],
        CURLOPT_TIMEOUT => 60,
    ]);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($res === false) return ['ok' => false, 'error' => 'আপলোড ব্যর্থ: ' . $err];
    $j = json_decode($res, true);
    if (!empty($j['data']['url'])) return ['ok' => true, 'url' => $j['data']['url']];
    return ['ok' => false, 'error' => 'ImgBB: ' . ($j['error']['message'] ?? 'অজানা ত্রুটি')];
}
