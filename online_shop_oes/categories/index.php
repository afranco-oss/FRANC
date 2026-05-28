<?php require_once '../includes/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-warning">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Categories</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Categories</h2>
        <button class="btn btn-warning mb-3" id="addBtn">Add Categorie</button>
        <table id="categoriesTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>Category</th><th>Description</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="categoriesModal">
        <div class="modal-dialog modal-lg"><form id="categoriesForm">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title">Categories Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="category_id" id="category_id">
                        <div class="col-md-12 mb-3"><label>Category Name</label><input type="text" name="category_name" class="form-control" required></div>
                        <div class="col-md-12 mb-3"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                </div></div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">Save</button>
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
    <script>
    $(function() {
        
        let table = $('#categoriesTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'category_id' },
                { data: 'category_name' },
                { data: 'description' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.category_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.category_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#categoriesForm')[0].reset();
            $('#category_id').val('');
            $('#categoriesModal .select2').val(null).trigger('change');
            $('#categoriesModal').modal('show');
            
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#category_id').val(row.category_id);
                $("[name='category_name']").val(row.category_name).trigger("change");
                $("[name='description']").val(row.description).trigger("change");
                $('#categoriesModal').modal('show');
                
            }, 'json');
        });
        $('#categoriesForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#category_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#categoriesModal').modal('hide');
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