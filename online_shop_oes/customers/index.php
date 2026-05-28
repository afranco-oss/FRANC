<?php require_once '../includes/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers - Online Shop OES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Online Shop OES</a>
            <span class="navbar-text text-white-50">Customers</span>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Customers</h2>
        <button class="btn btn-primary mb-3" id="addBtn">Add Customer</button>
        <table id="customersTable" class="table table-striped table-bordered w-100">
            <thead class="table-dark"><tr><th>ID</th><th>First</th><th>Last</th><th>Email</th><th>Phone</th><th>City</th><th>Country</th><th>Action</th></tr></thead>
        </table>
    </div>
    <div class="modal fade" id="customersModal">
        <div class="modal-dialog modal-lg"><form id="customersForm">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Customers Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><div class="row">
<input type="hidden" name="customer_id" id="customer_id">
                        <div class="col-md-6 mb-3"><label>First Name</label><input type="text" name="first_name" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Address</label><input type="text" name="address" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>City</label><input type="text" name="city" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label>Country</label><input type="text" name="country" class="form-control"></div>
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
    <script>
    $(function() {
        
        let table = $('#customersTable').DataTable({
            ajax: 'fetch.php',
            columns: [{ data: 'customer_id' },
                { data: 'first_name' },
                { data: 'last_name' },
                { data: 'email' },
                { data: 'phone' },
                { data: 'city' },
                { data: 'country' },
                { data: null, orderable: false, render: d =>
                    `<button class="btn btn-sm btn-warning editBtn" data-id="${d.customer_id}">Edit</button>
                     <button class="btn btn-sm btn-danger deleteBtn" data-id="${d.customer_id}">Delete</button>` }
            ]
        });
        
        $('#addBtn').on('click', function() {
            $('#customersForm')[0].reset();
            $('#customer_id').val('');
            $('#customersModal .select2').val(null).trigger('change');
            $('#customersModal').modal('show');
            
        });
        $(document).on('click', '.editBtn', function() {
            $.get('fetch.php', { id: $(this).data('id') }, function(data) {
                let row = data[0];
                $('#customer_id').val(row.customer_id);
                $("[name='first_name']").val(row.first_name).trigger("change");
                $("[name='last_name']").val(row.last_name).trigger("change");
                $("[name='email']").val(row.email).trigger("change");
                $("[name='phone']").val(row.phone).trigger("change");
                $("[name='address']").val(row.address).trigger("change");
                $("[name='city']").val(row.city).trigger("change");
                $("[name='country']").val(row.country).trigger("change");
                $('#customersModal').modal('show');
                
            }, 'json');
        });
        $('#customersForm').on('submit', function(e) {
            e.preventDefault();
            $.post($('#customer_id').val() ? 'update.php' : 'insert.php', $(this).serialize(), res => {
                $('#customersModal').modal('hide');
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