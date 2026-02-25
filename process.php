<?php
function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}

function computeDiscount($subtotal) {
    return $subtotal * 0.20;
}

function computeTax($discountedPrice) {
    return $discountedPrice * 0.12;
}

function computeFinalAmount($subtotal, $discount, $tax) {
    return ($subtotal - $discount) + $tax;
}

function formatCurrency($amount) {
    return "₱ " . number_format($amount, 2);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item     = $_POST['item'];
    $price    = $_POST['price'];
    $quantity = $_POST['quantity'];

    $subtotal    = computeSubtotal($price, $quantity);
    $discount    = computeDiscount($subtotal);
    $tax         = computeTax($subtotal - $discount);
    $finalAmount = computeFinalAmount($subtotal, $discount, $tax);

    $itemDisplay = strtoupper($item);       
    $itemLength  = strlen($item);            
    $finalAmount = round($finalAmount, 2);   
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nique_Transaction_Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="t-form result">
            <h1 style="margin: 0px 0px;">Transaction Summary</h1>
            <p><small style="color: #555;">Item name has <?= $itemLength ?> character(s).</small></p>

            <fieldset>
                <legend>Receipt</legend>

                <table class="receipt-table">
                    <tr>
                        <td><strong>Item Name</strong></td>
                        <td><?= htmlspecialchars($itemDisplay) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Price per Unit</strong></td>
                        <td><?= formatCurrency($price) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Quantity</strong></td>
                        <td><?= $quantity ?></td>
                    </tr>
                    <tr class="divider">
                        <td><strong>Subtotal</strong></td>
                        <td><?= formatCurrency($subtotal) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Discount (20%)</strong></td>
                        <td>- <?= formatCurrency($discount) ?></td>
                    </tr>
                    <tr>
                        <td><strong>VAT / Tax (12%)</strong></td>
                        <td>+ <?= formatCurrency($tax) ?></td>
                    </tr>
                    <tr class="total-row">
                        <td><strong>TOTAL AMOUNT TO PAY</strong></td>
                        <td><strong><?= formatCurrency($finalAmount) ?></strong></td>
                    </tr>
                </table>

            </fieldset>

            <a href="index.php">
                <input type="button" value="New Transaction">
            </a>
        </div>
    </div>
</body>
</html>