<?php require_once '../includes/init.php';
$orders = $pdo->query("SELECT order_id, CONCAT('Order #',order_id) AS order_label FROM orders ORDER BY order_id DESC")->fetchAll();
$products = $pdo->query("SELECT product_id, product_name FROM products ORDER BY product_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Items - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-info">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Order Items</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Order Items</h2>
        <button class="btn btn-info mb-3" id="addBtn">Add Order Item</button>
        <table id="order_itemsTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>Order</th><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="order_itemsModal">
        <div class="modal-dialog modal-lg"><form id="order_itemsForm">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Order Items Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="order_item_id" id="order_item_id">
                        <div class="col-md-6 mb-3"><label>Order</label>
                            <select name="order_id" class="form-select select2" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($orders as $o): ?>
                                <option value="<?= htmlspecialchars($o['order_id']) ?>"><?= htmlspecialchars($o['order_label']) ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6 mb-3"><label>Product</label>
                            <select name="product_id" class="form-select select2" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($products as $o): ?>
                                <option value="<?= htmlspecialchars($o['product_id']) ?>"><?= htmlspecialchars($o['product_name']) ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6 mb-3"><label>Qty</label><input type="number" name="quantity" class="form-control" step="0.01" required></div>
                        <div class="col-md-6 mb-3"><label>Unit Price</label><input type="number" name="unit_price" class="form-control" step="0.01" required></div>
                        <div class="col-md-6 mb-3"><label>Subtotal</label><input type="number" name="subtotal" class="form-control" step="0.01" required></div>
                </div></div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info">Save</button>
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
            $('#order_itemsModal .select2').select2({ theme: 'bootstrap-5', dropdownParent: $('#order_itemsModal'), width: '100%' });
        }

        let table = $('#order_itemsTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'order_item_id' },
                { data: 'order_label' },
                { data: 'product_name' },
                { data: 'quantity' },
                { data: 'unit_price' },
                { data: 'subtotal' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.order_item_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.order_item_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#order_itemsForm')[0].reset();
            $('#order_item_id').val('');
            $('#order_itemsModal .select2').val(null).trigger('change');
            $('#order_itemsModal').modal('show');
            setTimeout(initS2, 150);
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#order_item_id').val(row.order_item_id);
                $("[name='order_id']").val(row.order_id).trigger("change");
                $("[name='product_id']").val(row.product_id).trigger("change");
                $("[name='quantity']").val(row.quantity).trigger("change");
                $("[name='unit_price']").val(row.unit_price).trigger("change");
                $("[name='subtotal']").val(row.subtotal).trigger("change");
                $('#order_itemsModal').modal('show');
                setTimeout(initS2, 150);
            }, 'json');
        });
        $('#order_itemsForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#order_item_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#order_itemsModal').modal('hide');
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