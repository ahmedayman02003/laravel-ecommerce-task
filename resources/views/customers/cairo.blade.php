<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white p-3">
                <h3 class="mb-0">📍 Customers Located in Cairo</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Customer Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th class="pe-4">City</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td class="fw-bold ps-4 text-secondary">{{ $customer->customerName }}</td>
                            <td>{{ $customer->customerEmail }}</td>
                            <td><span class="badge bg-secondary">{{ $customer->customerPhone }}</span></td>
                            <td class="pe-4"><span class="badge bg-info text-dark text-capitalize">{{ $customer->customerCity }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>