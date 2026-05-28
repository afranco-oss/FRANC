<?php require_once '../includes/init.php';
$customers = $pdo->query("SELECT customer_id, CONCAT(first_name,' ',last_name) AS customer_name FROM customers ORDER BY last_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Orders</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Orders</h2>
        <button class="btn btn-dark mb-3" id="addBtn">Add Order</button>
        <table id="ordersTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>Customer</th><th>Date</th><th>Status</th><th>Total</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="ordersModal">
        <div class="modal-dialog modal-lg"><form id="ordersForm">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Orders Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="order_id" id="order_id">
                        <div class="col-md-6 mb-3"><label>Customer</label>
                            <select name="customer_id" class="form-select select2" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($customers as $o): ?>
                                <option value="<?= htmlspecialchars($o['customer_id']) ?>"><?= htmlspecialchars($o['customer_name']) ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6 mb-3"><label>Order Date</label><input type="date" name="order_date" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Status</label><input type="text" name="status" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Total</label><input type="number" name="total_amount" class="form-control" step="0.01" required></div>
                </div></div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-dark">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </form></div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    $(function() {
        
        function initS2() {
            $('#ordersModal .select2').select2({ theme: 'bootstrap-5', dropdownParent: $('#ordersModal'), width: '100%' });
        }

        let table = $('#ordersTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'order_id' },
                { data: 'customer_name' },
                { data: 'order_date' },
                { data: 'status' },
                { data: 'total_amount' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.order_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.order_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#ordersForm')[0].reset();
            $('#order_id').val('');
            $('#ordersModal .select2').val(null).trigger('change');
            $('#ordersModal').modal('show');
            setTimeout(initS2, 150);
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#order_id').val(row.order_id);
                $("[name='customer_id']").val(row.customer_id).trigger("change");
                $("[name='order_date']").val(row.order_date).trigger("change");
                $("[name='status']").val(row.status).trigger("change");
                $("[name='total_amount']").val(row.total_amount).trigger("change");
                $('#ordersModal').modal('show');
                setTimeout(initS2, 150);
            }, 'json');
        });
        $('#ordersForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#order_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#ordersModal').modal('hide');
                table.ajax.reload();
                Swal.fire('Success', res.message, 'success');
            }, 'json');
        });
        $(document).on('click', '.deleteBtn', function() {
            let id = $(this).data('id');
            Swal.fire({ title: 'Delete?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33' }).then(r => {
                if (r.isConfirmed) $.post('delete.php', { id }, res => { table.ajax.reload(); Swal.fire('Deleted', res.message, 'success'); }, 'json');
            });
        });
    });
    </script>
</body>
</html>