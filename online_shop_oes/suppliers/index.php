<?php require_once '../includes/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppliers - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-danger">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Suppliers</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Suppliers</h2>
        <button class="btn btn-danger mb-3" id="addBtn">Add Supplier</button>
        <table id="suppliersTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Contact</th><th>Phone</th><th>Email</th><th>City</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="suppliersModal">
        <div class="modal-dialog modal-lg"><form id="suppliersForm">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Suppliers Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="supplier_id" id="supplier_id">
                        <div class="col-md-6 mb-3"><label>Supplier Name</label><input type="text" name="supplier_name" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Contact</label><input type="text" name="contact_person" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>City</label><input type="text" name="city" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Country</label><input type="text" name="country" class="form-control"></div>
                </div></div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Save</button>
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
        
        let table = $('#suppliersTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'supplier_id' },
                { data: 'supplier_name' },
                { data: 'contact_person' },
                { data: 'phone' },
                { data: 'email' },
                { data: 'city' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.supplier_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.supplier_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#suppliersForm')[0].reset();
            $('#supplier_id').val('');
            $('#suppliersModal .select2').val(null).trigger('change');
            $('#suppliersModal').modal('show');
            
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#supplier_id').val(row.supplier_id);
                $("[name='supplier_name']").val(row.supplier_name).trigger("change");
                $("[name='contact_person']").val(row.contact_person).trigger("change");
                $("[name='phone']").val(row.phone).trigger("change");
                $("[name='email']").val(row.email).trigger("change");
                $("[name='city']").val(row.city).trigger("change");
                $("[name='country']").val(row.country).trigger("change");
                $('#suppliersModal').modal('show');
                
            }, 'json');
        });
        $('#suppliersForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#supplier_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#suppliersModal').modal('hide');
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