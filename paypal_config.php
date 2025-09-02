<?php
// Archivo de configuración de PayPal
define('PAYPAL_SANDBOX',TRUE);
// URL del sandbox de PayPal para pruebas
define('PAYPAL_URL','https://www.sandbox.paypal.com/cgi-bin/webscr');

// ID del cliente de PayPal (Client ID)
define('PAYPAL_ID','Aae9s5-1LzYJrTYa7RryINItSWa8GozIRZEcmeyneBtf20VIfQTLSVetqxumTCwfpUPGflYcY9p-zRAW');
define('PAYPAL_SECRET','EE1XD2Ty-vHn2yelO-xA3JqX50r3WI0kCJCvlmZHp3nmCi5e8vl7HvTtYAsEf80Zq0OaWeMMJs3sCXsJ');

// URLs de retorno, cancelación y notificación
define('PAYPAL_RETURN_URL', 'http://localhost/AVAShoes1.2/confirmar_compra.php');
define('PAYPAL_CANCEL_URL', 'http://localhost/AVAShoes1.2/carrito_de_compras.php');
define('PAYPAL_NOTIFY_URL', 'http://localhost/AVAShoes1.2/notify_paypal.php');

// Credenciales de la API de PayPal
define('PAYPAL_API_USERNAME', 'sb-pqtgp32133596_api1.business.example.com');
define('PAYPAL_API_PASSWORD', '8Y8C9UDURV6GQM9F');
define('PAYPAL_API_SIGNATURE', 'AQEHES0Eiay.TjBiRotNn.U6SHwMAaY.ZpuXNo34XMY5EMbQag6IA6Z3');

// URL de la API de PayPal para solicitudes NVP/SOAP
define('PAYPAL_API_URL', 'https://api-3t.sandbox.paypal.com/nvp');

// Versión de la API de PayPal
define('PAYPAL_API_VERSION', '204.0');
?>

