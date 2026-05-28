<?php require_once '../includes/init.php';
$products = $pdo->query("SELECT product_id, product_name FROM products ORDER BY product_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Inventory</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Inventory</h2>
        <button class="btn btn-secondary mb-3" id="addBtn">Add Inventory</button>
        <table id="inventoryTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>Product</th><th>Stock</th><th>Min</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="inventoryModal">
        <div class="modal-dialog modal-lg"><form id="inventoryForm">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title">Inventory Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="inventory_id" id="inventory_id">
                        <div class="col-md-6 mb-3"><label>Product</label>
                            <select name="product_id" class="form-select select2" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($products as $o): ?>
                                <option value="<?= htmlspecialchars($o['product_id']) ?>"><?= htmlspecialchars($o['product_name']) ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6 mb-3"><label>Stock</label><input type="number" name="stock_quantity" class="form-control" step="0.01" required></div>
                        <div class="col-md-6 mb-3"><label>Min Level</label><input type="number" name="min_stock_level" class="form-control" step="0.01" required></div>
                </div></div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary">Save</button>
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
            $('#inventoryModal .select2').select2({ theme: 'bootstrap-5', dropdownParent: $('#inventoryModal'), width: '100%' });
        }

        let table = $('#inventoryTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'inventory_id' },
                { data: 'product_name' },
                { data: 'stock_quantity' },
                { data: 'min_stock_level' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.inventory_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.inventory_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#inventoryForm')[0].reset();
            $('#inventory_id').val('');
            $('#inventoryModal .select2').val(null).trigger('change');
            $('#inventoryModal').modal('show');
            setTimeout(initS2, 150);
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#inventory_id').val(row.inventory_id);
                $("[name='product_id']").val(row.product_id).trigger("change");
                $("[name='stock_quantity']").val(row.stock_quantity).trigger("change");
                $("[name='min_stock_level']").val(row.min_stock_level).trigger("change");
                $('#inventoryModal').modal('show');
                setTimeout(initS2, 150);
            }, 'json');
        });
        $('#inventoryForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#inventory_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#inventoryModal').modal('hide');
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