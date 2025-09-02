<?php
require_once 'cone.php';

$raw_post_data = file_get_contents('php://input');
$raw_post_array = explode('&', $raw_post_data);
$myPost = array();
foreach ($raw_post_array as $keyval) {
    $keyval = explode('=', $keyval);
    if (count($keyval) == 2)
        $myPost[$keyval[0]] = urldecode($keyval[1]);
}

// Validar IPN
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://www.paypal.com/cgi-bin/webscr');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array_merge($myPost, array('cmd' => '_notify-validate'))));
$response = curl_exec($ch);
curl_close($ch);

if (strcmp($response, "VERIFIED") == 0) {
    // IPN es verificado
    $paymentID = $myPost['txn_id'];
    $paymentAmount = $myPost['mc_gross'];
    $paymentStatus = $myPost['payment_status'];
    $payerID = $myPost['payer_id'];
    $userID = $_SESSION['id_usuario'];

    // Guardar detalles del pago en la base de datos
    $stmt = $conn->prepare("INSERT INTO pagos (id_usuario, payment_id, amount, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('isds', $userID, $paymentID, $paymentAmount, $paymentStatus);
    $stmt->execute();
    $stmt->close();
}
?>
