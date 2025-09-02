<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://www.paypal.com/sdk/js?client-id=AcHI4cNimsl6w7E9d85a1kiECkC9ZtuytPHhu9YFFs_cBSozigQDs2bpeF_yvkeL-LD9NyOx6mYll1F5&currency=MXN"></script>
    

</head>
<body>

<div id="paypal-button-conteiner"></div>

<script>
    paypal.Buttons({
        style:{
            color: 'blue',
            shape: 'pill',
            label: 'pay'
        },
        createOrder: function(data, actions){
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: 100
                    }
                }]
            });
        },

        onApprove: function(data, actions){
            actions.order.capture().then(function (detalles){
                window.location.href="carrito3_confirmar_compra.html";
            });
        },

        onCancel: function(data){
            alert("pago Cancelado")
            console.log(data)
        }
    }).render('#paypal-button-conteiner');
</script>
    
</body>
</html>