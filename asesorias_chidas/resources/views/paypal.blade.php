<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con PayPal</title>
</head>
<body>
<script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=MXN"></script>
<h2>Total a pagar: ${{ $total }} MXN</h2>
<div id="paypal-button-container"></div>
<script>
    paypal.Buttons({
        createOrder: function(){
            return fetch("{{ route('paypal.create') }}",{
                method: "POST",
                headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify({
                total: "{{ $total }}"
             })
            }).then(res => res.json())
            .then(data => data.id); 
    },
        onApprove: function (data){
            return fetch(   "{{ route('paypal.capture') }}", {
                method:"POST",
                headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                orderID: data.orderID
            })
            }).then(res => res.json())
            .then(details => {
              alert("Pago exitoso ✔️");
              console.log(details);
          });
        }
    }).render('#paypal-button-container');
</script>
</body>
</html>




