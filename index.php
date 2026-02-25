<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nique_Transaction_System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <form class="t-form" action="process.php" method="POST" autocomplete="on">
            <h1 style="margin: 0px 0px;">Simple Transaction Form</h1>
            <p><small style="color: #555;">Please fill in all the fields.</small></p>
            <fieldset>
                <legend>Transaction Details</legend>

                <label for="item">Item Name:</label>
                <input type="text" id="item" name="item" placeholder="Enter Item Name" required>

                <label for="price">Price (₱):</label>
                <input type="number" id="price" name="price" placeholder="Enter price" min="0" step="0.01" required>

                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" placeholder="How many?" min="1" required>

                <input type="submit" value="Process Transaction">
            </fieldset>
        </form>
    </div>
</body>
</html>