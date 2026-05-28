<?php require_once '../includes/init.php';
$orders = $pdo->query("SELECT order_id, CONCAT('Order #',order_id,' ($',total_amount,')') AS order_label FROM orders ORDER BY order_id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Payments</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Payments</h2>
        <button class="btn btn-primary mb-3" id="addBtn">Add Payment</button>
        <table id="paymentsTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>Order</th><th>Date</th><th>Method</th><th>Amount</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="paymentsModal">
        <div class="modal-dialog modal-lg"><form id="paymentsForm">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Payments Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="payment_id" id="payment_id">
                        <div class="col-md-6 mb-3"><label>Order</label>
                            <select name="order_id" class="form-select select2" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($orders as $o): ?>
                                <option value="<?= htmlspecialchars($o['order_id']) ?>"><?= htmlspecialchars($o['order_label']) ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6 mb-3"><label>Date</label><input type="date" name="payment_date" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Method</label><input type="text" name="payment_method" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Amount</label><input type="number" name="amount" class="form-control" step="0.01" required></div>
                </div></div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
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
            $('#paymentsModal .select2').select2({ theme: 'bootstrap-5', dropdownParent: $('#paymentsModal'), width: '100%' });
        }

        let table = $('#paymentsTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'payment_id' },
                { data: 'order_label' },
                { data: 'payment_date' },
                { data: 'payment_method' },
                { data: 'amount' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.payment_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.payment_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#paymentsForm')[0].reset();
            $('#payment_id').val('');
            $('#paymentsModal .select2').val(null).trigger('change');
            $('#paymentsModal').modal('show');
            setTimeout(initS2, 150);
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#payment_id').val(row.payment_id);
                $("[name='order_id']").val(row.order_id).trigger("change");
                $("[name='payment_date']").val(row.payment_date).trigger("change");
                $("[name='payment_method']").val(row.payment_method).trigger("change");
                $("[name='amount']").val(row.amount).trigger("change");
                $('#paymentsModal').modal('show');
                setTimeout(initS2, 150);
            }, 'json');
        });
        $('#paymentsForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#payment_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#paymentsModal').modal('hide');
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