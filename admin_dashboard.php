<?php
include 'db.php';
$sql = "
    SELECT 
        o.Cust_Id,
        c.Name AS Customer,
        o.PName AS Product,
        SUM(o.Quantity) AS Quantity,
        SUM(o.Total) AS Total
    FROM Orders o
    JOIN Customers c ON o.Cust_Id = c.CustomerId
    GROUP BY o.Cust_Id, o.PName
    ORDER BY o.Cust_Id, o.PName
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - Grouped Orders</title>
    <style>
        /* Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        body {
            margin: 0;
            font-family: 'Roboto', Arial, sans-serif;
            background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
            color: #222;
        }

        .container {
            background: #ffffffdd;
            border-radius: 15px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
            max-width: 900px;
            width: 100%;
            padding: 30px 40px;
            box-sizing: border-box;
        }

        h2 {
            color: #1565c0;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            background-color: #e1f5fe;
            box-shadow: 0 4px 15px rgba(66, 165, 245, 0.3);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            text-align: center;
            padding: 15px 12px;
        }

        th {
            background-color: #42a5f5;
            color: white;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 0.8px;
        }

        tbody tr {
            background: white;
            border-radius: 10px;
            transition: background-color 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        tbody tr:hover {
            background-color: #bbdefb;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(66, 165, 245, 0.35);
        }

        tbody td {
            font-size: 15px;
            color: #333;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px 15px;
            }

            th, td {
                padding: 10px 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>All Customer Orders (Grouped by Product)</h2>
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Total (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['Customer']) ?></td>
                        <td><?= htmlspecialchars($row['Product']) ?></td>
                        <td><?= $row['Quantity'] ?></td>
                        <td><?= number_format($row['Total'], 2) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
