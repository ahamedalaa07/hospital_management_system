<script src="https://www.paypal.com/sdk/js?client-id=Ac87lrZlx5KSi6B-TVhBIY21V-nIOQrthtY-RNGHQGZ2x7mht5Of7SGBq2498OgAYrvc-picKoa5Lk4RAc87lrZlx5KSi6B-TVhBIY21V-nIOQrthtY-RNGHQGZ2x7mht5Of7SGBq2498OgAYrvc-picKoa5Lk4R"></script>
 
<div id="paypal-button-container"></div>
<script>
    paypal.Buttons({
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: { value: '10.00' } // Transaction amount
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                alert('Transaction completed by ' + details.payer.name.given_name);
            });
        }
    }).render('#paypal-button-container');
</script>
