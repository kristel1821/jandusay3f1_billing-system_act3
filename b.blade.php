<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bills</title>
</head>
<body>
    <h1>{{$title}}</h1>
    <p><strong>Customer Name:</strong> {{ $full_name }}</p>
    <p><strong>Customer Type:</strong> {{ $customer_type }}</p>
    <p><strong>Consumption:</strong> {{ $consumption }} kWh</p>
    <p><strong>Base Bill:</strong> ₱{{ number_format($base_bill, 2) }}</p>
    <p><strong>Fixed Charge:</strong> ₱{{ number_format($fixed_charge, 2) }}</p>
    <p><strong>Discount:</strong> ₱{{ number_format($discount, 2) }}</p>
     <p><strong>Total Bill:</strong> ₱{{ number_format($total_bill, 2) }}</p>
     <script>
        let title = "{!! $title !!}";
        let full_name = "{!! $full_name !!}";
        let customer_type = "{!! $customer_type !!}";
        let consumption = "{!! $consumption !!}";
        let base_bill = "{!! number_format($base_bill, 2) !!}";
        let fixed_charge = "{!! number_format($fixed_charge, 2) !!}";
        let discount = "{!! number_format($discount, 2) !!}";
        let total_bill = "{!! number_format($total_bill, 2) !!}";
        

        alert(
            `${title}\n`+
            `Customer Name: ${full_name}\n` +
            `Customer Type: ${customer_type}\n` +
            `Consumption: ${consumption} kWh\n` +
            `Base Bill: ₱${base_bill}\n` +
            `Fixed Charge: ₱${fixed_charge}\n` +
            `Discount: ₱${discount}\n` +
            `Total Bill: ₱${total_bill}`
        );
    </script>
</body>
</html>