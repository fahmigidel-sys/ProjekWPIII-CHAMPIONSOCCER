<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$token = \Midtrans\Snap::getSnapToken([
    'transaction_details' => ['order_id' => 'TEST-EMBED-' . time(), 'gross_amount' => 10000],
    'customer_details' => ['first_name'=>'T','last_name'=>'T','email'=>'t@t.com','phone'=>'0811']
]);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Embed</title>
</head>
<body>
    <h1>TEST MIDTRANS EMBED</h1>
    <div id="snap-container" style="border: 2px solid red; width: 400px; height: 600px;"></div>
    
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo config('midtrans.client_key'); ?>"></script>
    <script>
        console.log("Token: ", "<?php echo $token; ?>");
        window.snap.embed("<?php echo $token; ?>", {
            embedId: 'snap-container',
            onSuccess: function (result) { alert('Success'); },
            onPending: function (result) { alert('Pending'); },
            onError: function (result) { alert('Error: ' + JSON.stringify(result)); },
            onClose: function () { alert('Closed'); }
        });
    </script>
</body>
</html>
