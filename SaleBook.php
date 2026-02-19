<?php
$invoice_no = "INV-20260214-180407";
$date = date("m/d/Y, h:i A");
$customers = [
    [
        "id" => "1902930",
        "name" => "Rith",
        "gender" => "Male",
        "phone" => "012345678",
        "address" => "Phnom Penh, Cambodia"
    ],
    [
        "id" => "C002",
        "name" => "Dyna",
        "gender" => "Female",
        "phone" => "098765432",
        "address" => "Siem Reap, Cambodia"
    ]
];

$customer = $customers[0];
$staff = [
    "id" => "1903,1203",
    "name" => "Sophary,Mara"
];
$items = [
    ["name" => "C++", "price" => 10000, "qty" => 8],
    ["name" => "C#", "price" => 40000, "qty" => 14],
    ["name" => "Java", "price" => 25000, "qty" => 17]
];

$discount = 65000.00;
$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['qty'];
}

$grand_total = $subtotal - $discount;

$paid = 1200000;
$change = $paid - $grand_total;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            width: 700px;
            margin: auto;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .left div, .right div {
            margin-bottom: 5px;
        }

        .totals {
            margin-top: 20px;
            text-align: right;
        }

        .grand-total {
            font-size: 22px;
            font-weight: bold;
            margin-top: 15px;
            text-align: right;
        }

        .payment {
            margin-top: 20px;
            text-align: left;
        }
    </style>
</head>
<body>

<h2>RUPP CO,LTD, Trading</h2>

<div class="invoice-header">
    <div class="left">
        <div><strong>Customer:</strong> <?php echo $customer['name']; ?></div>
        <div><strong>Customer ID:</strong> <?php echo $customer['id']; ?></div>
        <div><strong>Gender:</strong> <?php echo $customer['gender']; ?></div>
        <div><strong>Phone:</strong> <?php echo $customer['phone']; ?></div>
        <div><strong>Address:</strong> <?php echo $customer['address']; ?></div>
    </div>

    <div class="right">
        <div><strong>Invoice ID:</strong> <?php echo $invoice_no; ?></div>
        <div><strong>Date:</strong> <?php echo $date; ?></div>
        <div><strong>Staff Name:</strong> <?php echo $staff['name']; ?></div>
        <div><strong>Staff ID:</strong> <?php echo $staff['id']; ?></div>
    </div>
</div>

<table>
    <tr>
        <th>Item</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
    </tr>
    <?php foreach ($items as $item): ?>
    <tr>
        <td><?php echo $item['name']; ?></td>
        <td><?php echo number_format($item['price'], 2); ?></td>
        <td><?php echo $item['qty']; ?></td>
        <td><?php echo number_format($item['price'] * $item['qty'], 2); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="totals">
    Subtotal: <?php echo number_format($subtotal, 2); ?> KHR<br>
    Discount: -<?php echo number_format($discount, 2); ?> KHR
</div>

<div class="grand-total">
    Grand Total: <?php echo number_format($grand_total, 2); ?> KHR
</div>

<div class="payment">
    <hr>
    <h4>PAYMENT</h4>
    Paid: <?php echo number_format($paid, 2); ?> KHR<br>
    Change: <?php echo number_format($change, 2); ?> KHR
</div>

</body>
</html>
