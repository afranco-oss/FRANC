<?php require_once '../includes/init.php';
$categories = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name")->fetchAll();
$suppliers = $pdo->query("SELECT supplier_id, supplier_name FROM suppliers ORDER BY supplier_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Products</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Products</h2>
        <button class="btn btn-success mb-3" id="addBtn">Add Product</button>
        <table id="productsTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>Product</th><th>Category</th><th>Supplier</th><th>Price</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="productsModal">
        <div class="modal-dialog modal-lg"><form id="productsForm">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Products Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="product_id" id="product_id">
                        <div class="col-md-6 mb-3"><label>Product Name</label><input type="text" name="product_name" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Category</label>
                            <select name="category_id" class="form-select select2">
                                <option value="">-- Select --</option>
                                <?php foreach ($categories as $o): ?>
                                <option value="<?= htmlspecialchars($o['category_id']) ?>"><?= htmlspecialchars($o['category_name']) ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6 mb-3"><label>Supplier</label>
                            <select name="supplier_id" class="form-select select2">
                                <option value="">-- Select --</option>
                                <?php foreach ($suppliers as $o): ?>
                                <option value="<?= htmlspecialchars($o['supplier_id']) ?>"><?= htmlspecialchars($o['supplier_name']) ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="col-md-6 mb-3"><label>Price</label><input type="number" name="price" class="form-control" step="0.01" required></div>
                        <div class="col-md-12 mb-3"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                </div></div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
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
            $('#productsModal .select2').select2({ theme: 'bootstrap-5', dropdownParent: $('#productsModal'), width: '100%' });
        }

        let table = $('#productsTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'product_id' },
                { data: 'product_name' },
                { data: 'category_name' },
                { data: 'supplier_name' },
                { data: 'price' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.product_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.product_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#productsForm')[0].reset();
            $('#product_id').val('');
            $('#productsModal .select2').val(null).trigger('change');
            $('#productsModal').modal('show');
            setTimeout(initS2, 150);
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#product_id').val(row.product_id);
                $("[name='product_name']").val(row.product_name).trigger("change");
                $("[name='category_id']").val(row.category_id).trigger("change");
                $("[name='supplier_id']").val(row.supplier_id).trigger("change");
                $("[name='price']").val(row.price).trigger("change");
                $("[name='description']").val(row.description).trigger("change");
                $('#productsModal').modal('show');
                setTimeout(initS2, 150);
            }, 'json');
        });
        $('#productsForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#product_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#productsModal').modal('hide');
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