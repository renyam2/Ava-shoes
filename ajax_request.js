document.addEventListener('DOMContentLoaded', function() {
    // Asegúrate de que total esté definido en el contexto global
    const totalConIva = typeof total !== 'undefined' ? total : 0;

    // Limpiar el contenedor del botón de PayPal
    document.querySelector('#paypal-button-container').innerHTML = '';

    paypal.Buttons({
        style: {
            color: 'blue',
            shape: 'pill',
            label: 'pay',
        },
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: totalConIva.toString()  // Asegúrate de convertir a cadena
                    }
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                console.log('Detalles de la transacción:', details);

                // Preparar los datos para enviar al servidor
                const datos = {
                    amount: totalConIva,  // Pasar el total con IVA
                    cantidad: document.querySelectorAll('tbody tr').length,  // Ajustar según los productos
                    payer_email: details.payer.email_address,
                    token: data.orderID,
                    PayerID: data.payerID,
                    id_sucursal: document.querySelector('input[name="sucursal"]') ? document.querySelector('input[name="sucursal"]').value : '',  // Asegúrate de que el input exista
                    productos: JSON.parse(document.querySelector('#productos').textContent)  // Usar el contenido JSON válido
                };

                console.log('Datos a enviar:', datos);  // Verificar los datos a enviar

                return fetch('guardar_compra.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(datos)
                })
                .then(response => response.json())
                .then(res => {
                    console.log('Respuesta del servidor:', res);
                    if (res.status === 'success') {
                        window.location.href = 'confirmar_compra.php?token=' + encodeURIComponent(datos.token);
                    } else {
                        alert('Error: ' + res.message);
                    }
                })
                .catch(error => {
                    console.error('Error en la solicitud:', error);
                    alert('Error al procesar la compra. Por favor, inténtalo de nuevo.');
                });
            });
        }
    }).render('#paypal-button-container');
});
