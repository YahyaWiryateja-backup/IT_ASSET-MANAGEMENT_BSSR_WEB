@extends('layouts.main')
<meta name="csrf-token" content="{{ csrf_token() }}">
@section('content')
<div class="content">
    <h2>Storage Departement</h2>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    @auth
                        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#insertModal">
                                Add Storage
                            </button>
                        @endif
                    @endauth
                    <a href="{{ route('storage.index2') }}" class="btn btn-primary">Chart</a>
                    <div class="table-responsive">
                        <table class="table table-striped-bordered" id="storage-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Departemen Kontrol</th>
                                    <th>Kapasitas</th>
                                    <th>Used</th>
                                    <th>tanggal</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="insertModal" tabindex="-1" role="dialog" aria-labelledby="insertModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="insertModalLabel">Add Storage</h5>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="was-validated" id="insertForm" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="departemen" class="col-form-label">Departemen:</label>
                            <input type="text" class="form-control" id="departemen" name="departemen" placeholder="Departemen" required>
                        </div>
                        <div class="form-group">
                            <label for="kapasitas" class="col-form-label">Kapasitas (GB):</label>
                            <input type="number" class="form-control" id="kapasitas" name="kapasitas" placeholder="Kapasitas" required>
                        </div>
                        <div class="form-group">
                            <label for="used" class="col-form-label">Used (GB):</label>
                            <input type="number" class="form-control" id="used" name="used" placeholder="Used" required>
                        </div>
                        <div class="form-group">
                            <label for="available" class="col-form-label">Available (GB):</label>
                            <input type="number" class="form-control" id="available" name="available" placeholder="Available" readonly>
                        </div>
                        <div class="form-group">
                            <label for="tanggal" class="col-form-label">Tanggal:</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" placeholder="Tanggal" required>
                        </div>
                        <button type="submit" class="btn btn-primary" id="simpan">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="insertModal2" tabindex="-1" role="dialog" aria-labelledby="insertModalLabel2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="insertModalLabel2">Add Storage Departemen</h5>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="was-validated" id="insertForm2" method="post">
                        @csrf
                        <input type="hidden" id="departemen_id" name="departemen_id">
                        <div class="form-group">
                            <label for="kapasitas" class="col-form-label">Kapasitas (GB):</label>
                            <input type="number" class="form-control" id="kapasitas2" name="kapasitas" placeholder="Kapasitas"  readonly>
                        </div>
                        <input type="hidden" id="kapasitas3" name="kapasitas3">
                        <div class="form-group">
                            <label for="used2" class="col-form-label">Used (GB):</label>
                            <input type="number" class="form-control" id="used2" name="used" placeholder="Used" required step="any">
                        </div>
                        <div class="form-group">
                            <label for="available" class="col-form-label">Available (GB):</label>
                            <input type="number" class="form-control" id="available2" name="available" placeholder="Available" readonly step="any">
                        </div>
                        <div class="form-group">
                            <label for="tanggal" class="col-form-label">Tanggal:</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" placeholder="Tanggal" required>
                        </div>
                        <button type="submit" class="btn btn-primary" id="simpan2">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Storage</h5>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped-bordered" id="history-table" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Department</th>
                                <th>Kapasitas</th>
                                <th>Used</th>
                                <th>Available</th>
                                <th>Percent</th>
                                <th>Pergerakan</th>
                                <th>Tanggal</th>
                                @auth
                                    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
                                        <th>Action</th>
                                    @endif
                                @endauth
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        fetch_data();
   
            $('#insertForm').on('submit', function(event) {
            event.preventDefault();
            $.ajax({
                url: "{{ route('storage.store') }}",
                method: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function(data) {
                    if (data.status) {
                        $('#insertForm')[0].reset();
                        $('body').removeClass('modal-open');
                        $('#insertModal').removeClass('show');
                        $('.modal-backdrop').remove();

                        $('#storage-table').DataTable().ajax.reload();
                        alert(data.message);
                    } else {
                        alert('Failed to save data');
                    }
                },
                error: function(xhr, status, error) {
                    alert('An error occurred: ' + error);
                }
            });
        });
    });

    function fetch_data() {
        $('#storage-table').DataTable({
            aLengthMenu: [
                [25, 50, 100, 200, -1],
                [25, 50, 100, 200, "All"]
            ],
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('storage.data') }}",
                type: "GET"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_Row_Index', className: "text-center", orderable: false, searchable: false },
                { data: 'departemen', name: 'departemen' },
                { data: 'kapasitas', name: 'kapasitas' },
                { data: 'used', name: 'used' },
                { data: 'tanggal', name: 'tanggal' },
                { data: 'action', className: "text-center", orderable: false, searchable: false }
            ]
        });
    }

    function fetch_data2(id) {

        const showActionColumn = @json(auth()->user() ? (auth()->user()->role === 'admin' || auth()->user()->role === 'staff') : false);

        $('#history-table').DataTable({
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('storage.data2') }}",
                type: "GET",
                data: { id: id }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_Row_Index', className: "text-center", orderable: false, searchable: false },
                { data: 'departemen', name: 'departemen' },
                { data: 'kapasitas', name: 'kapasitas' },
                { data: 'used', name: 'used' },
                { data: 'available', name: 'available' },
                { data: 'persen', name: 'persen' },
                { data: 'move', name: 'move' },
                { data: 'tanggal', name: 'tanggal' },
                ...(showActionColumn ? [{
                    data: 'action',
                    className: "text-center",
                    orderable: false,
                    searchable: false
                }] : [])
            ]
        });
    }

    function view(id) {
        $.ajax({
            type: 'GET',
            data: { id: id },
            success: function(data) {
               
                $('#viewModal').modal('show');
                fetch_data2(id);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }

    $('#used').on('input', function() {
        var kapasitas = parseInt($('#kapasitas').val());
        var used = parseInt($(this).val());
        var available = kapasitas - used;
        $('#available').val(available);
    });

    $('#used2').on('input', function() {
        var kapasitas = parseFloat($('#kapasitas3').val());
        var used = parseFloat($(this).val());
        if (used > kapasitas) {
            alert('Jumlah yang digunakan tidak boleh melebihi kapasitas yang tersedia.');
            $(this).val(null);
            used = kapasitas;
        }
        var available = kapasitas - used;
        $('#available2').val(available.toFixed(2));
    });


    function add(departemenId, departemenName) {
        console.log("Add function called with:", departemenId, departemenName);        
        $.ajax({
            type: 'GET',
            url: '{{ route("storage.latestAvailable") }}',
            data: { departemen_id: departemenId },
            success: function(response) {
                if (response.status) {
                    var kapasitas = response.available; 
                    $('#insertForm2')[0].reset();
                    $('#departemen_id').val(departemenId);
                    $('#insertModalLabel2').text('Add Storage Departemen (' + departemenName + ')');
                    $('#insertModal2').modal('show');
                    $('#kapasitas2').val(kapasitas);
                } else {
                    alert('Failed to fetch latest available data.');
                }
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
        $.ajax({
            type: 'GET',
            url: '{{ route("storage.latestAvailable2") }}', // Endpoint untuk kapasitas3
            data: { departemen_id: departemenId },
            success: function(response) {
                if (response.status) {
                    var kapasitas3 = response.kapasitas; 
                    $('#kapasitas3').val(kapasitas3);
                } else {
                    alert('Failed to fetch kapasitas data.');
                }
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }

    $('#insertForm2').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: '{{ route("storage.store2") }}',
            data: $(this).serialize(),
            success: function(response) {
                if (response.status) {
                    $('#insertModal2').modal('hide');
                    $('#history-table').DataTable().ajax.reload();
                    alert('data berhasil di simpan');
                } else {
                    alert('bulan dan tahun sudah ada pada data. hapus data terlebih dahulu untuk merubah');
                }
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    });

    function closeModal()
    {
        $('.modal').modal('hide');
    }

    function deleteStorageHistory(id) {
        Swal.fire({
            title: "Anda Yakin Ingin Menghapus Storage?",
            text: "Menghapus Storage Permanen",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "DELETE",
                    url: '/storage/history/delete/' + id,
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Storage telah terhapus.",
                            icon: "success"
                        }).then(() => {
                            $('#history-table').DataTable().ajax.reload();
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: "Error!",
                            text: "Tidak Dapat Menghapus Data Awal.",
                            icon: "error"
                        });
                    }
                });
            }
        });
    }
</script>
@endpush