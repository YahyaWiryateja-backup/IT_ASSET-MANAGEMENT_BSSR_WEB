@extends('layouts.main')

@section('content')
<div class="content">
    <h2>User Management</h2>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#insertModal">
                        Add User
                    </button>                      
                    <div class="table-responsive">
                        <table class="table table-striped-bordered" id="users-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <hr>
                    <div class="stats">
                        <i class="fa fa-history"></i> Made By Yahya W.S
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="insertModal" tabindex="-1" aria-labelledby="insertModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="userForm" action="{{ route('user.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="insertModalLabel">Add User</h5>
                        <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">   
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Username</label>
                            <input type="text" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">---Pilih Role---</option>
                                <option value="admin">Admin</option>
                                <option value="staff">Staff</option>
                                <option value="guest">Guest</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editUserForm" action="{{ route('user.edit') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">   
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editUserId" name="id">
                        <div class="form-group">
                            <label for="editName">Name</label>
                            <input type="text" class="form-control" id="editName" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="editEmail">Username</label>
                            <input type="text" class="form-control" id="editEmail" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="editPassword">Password</label>
                            <input type="password" class="form-control" id="editPassword" name="password">
                        </div>
                        <div class="form-group">
                            <label for="editRole">Role</label>
                            <select class="form-control" id="editRole" name="role" required>
                                <option value="">---Pilih Role---</option>
                                <option value="admin">Admin</option>
                                <option value="staff">Staff</option>
                                <option value="guest">Guest</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        fetch_data();

        $('#userForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('user.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('#insertModal').removeClass('show'); ////////
                    $('.modal-backdrop').remove();
                    $('#users-table').DataTable().ajax.reload();
                    clearFormInputs();

                    Swal.fire({
                        icon: 'success',
                        title: 'User Added',
                        text: response.success,
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = '';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages += errors[key] + '<br>';
                            }
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: errorMessages,
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Username Sudah Terpakai',
                        });
                    }
                }
            });
        });

        $('#editUserForm').on('submit', function(e) {
            e.preventDefault();

            var formData = $(this).serialize();
            formData += '&' + '{{ csrf_token() }}';

            $.ajax({
                url: "{{ route('user.edit') }}",
                method: "PUT",
                data: formData,
                success: function(response) {
                    $('#editModal').modal('hide');
                    $('#users-table').DataTable().ajax.reload();

                    Swal.fire({
                        icon: 'success',
                        title: 'User Updated',
                        text: response.success,
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update user data!',
                    });
                }
            });
        });



    });

    function closeModal()
    {
        $('.modal').modal('hide');
    }

    function clearFormInputs() {
            $('#insertModal').find('input, select, textarea').val('');
        }

    function fetch_data() {
        $('#users-table').DataTable({
            aLengthMenu: [
                [25, 50, 100, 200, -1],
                [25, 50, 100, 200, "All"]
            ],
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('user.data') }}",
                type: "GET"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_Row_Index', className: "text-center", orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role', name: 'role' },
                { data: 'action', className: "text-center", orderable: false, searchable: false }
            ]
        });
    }

    function edituser(id) {
        $.ajax({
            type: "GET",
            url: "{{ route('user.get') }}",
            data: {
                "_token": "{{ csrf_token() }}",
                id: id
            },
            dataType: 'JSON',
            success: function(res) {
                $('#editUserId').val(res[0].id);
                $('#editName').val(res[0].name);
                $('#editEmail').val(res[0].email);
                $('#editRole').val(res[0].role);        
                $('#editPassword').val(res[0].password);
                $('#editModal').modal('show');
            }
        });
    }

    
    function deleteuser(id) {
        Swal.fire({
            title: "Anda Yakin Ingin Menghapus Akun?",
            text: "Menghapus Akun Permanen",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "DELETE",
                    url: 'users/delete/' + id,
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "User telah terhapus.",
                            icon: "success"
                        }).then(() => {
                            $('#users-table').DataTable().ajax.reload();
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: "Error!",
                            text: "User Tidak dapat terhapus",
                            icon: "error"
                        });
                    }
                });
            }
        });
    }

</script>
@endpush
