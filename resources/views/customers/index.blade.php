<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h1 {
            font-size: 24px;
            color: #1a202c;
            margin-bottom: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .btn-add {
            background: #2563eb;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background 0.2s;
        }

        .btn-add:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px 10px;
            background: #f8fafc;
            color: #334155;
            font-weight: 600;
            font-size: 14px;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
            font-size: 14px;
        }

        tr:hover {
            background: #f8fafc;
        }

        .actions a {
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 13px;
            margin-right: 5px;
        }

        .btn-edit {
            background: #f59e0b;
            color: #fff;
        }

        .btn-edit:hover {
            background: #d97706;
        }

        .btn-delete {
            background: #ef4444;
            color: #fff;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 40px 0;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Customer List</h1>
            <a href="/customers/create" class="btn-add">+ Add Customer</a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert"><?php echo session('success'); ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($customers as $customer): ?>
                <tr>
                    <td><?php echo $customer->id; ?></td>
                    <td><?php echo $customer->name; ?></td>
                    <td><?php echo $customer->address; ?></td>
                    <td><?php echo $customer->gender; ?></td>
                    <td><?php echo $customer->dob; ?></td>
                    <td class="actions">
                        <a href="/customers/<?php echo $customer->id; ?>/edit" class="btn-edit">Edit</a>
                        <a href="/customers/delete/<?php echo $customer->id; ?>" class="btn-delete" onclick="return confirm('Delete this customer?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if(count($customers) == 0): ?>
                <tr>
                    <td colspan="6" class="empty">No customers found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>