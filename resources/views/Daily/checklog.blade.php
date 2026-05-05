@extends('layouts.main')

@section('content')
<div class="content">
    <div class="row">
        <div class="col">
            @auth
                @if (auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
                    <a href="{{ route('checkhistory.index') }}" class="btn btn-primary">
                        Check History
                    </a>                        
                @endif
            @endauth
            <h2>Pratinjau Ulang</h2>
            <div class="card">
                <div class="card-body">
                    <h3>Server</h3>
                    <div class="table-responsive">
                        <table class="table table-striped-bordered" id="serverlog-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Server</th>
                                    <th>Kebersihan</th>
                                    <th>update network layout</th>
                                    <th>update wiring diagram</th>
                                    <th>update rack server layout</th>
                                    <th>update peripheral layout</th>
                                    <th>keterangan</th>
                                    <th>tanggal</th>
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
            <div class="card">
                <div class="card-body">
                    <h3>Maintenance</h3>
                    <div class="table-responsive">
                        <table class="table table-striped-bordered" id="maintenancelog-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>User</th>
                                    <th>Departemen</th>
                                    <th>Computer Name</th>
                                    <th>IP Address</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Merk</th>
                                    <th>Model</th>
                                    <th>SN</th>
                                    <th>SN Status</th>
                                    <th>Processor</th>
                                    <th>Processor GHz</th>
                                    <th>Processor Status</th>
                                    <th>Memory Size</th>
                                    <th>Memory Status</th>
                                    <th>Harddisk Size</th>
                                    <th>Harddisk Status</th>
                                    <th>Keyboard Merk</th>
                                    <th>Keyboard SN</th>
                                    <th>Keyboard Status</th>
                                    <th>Mouse Merk</th>
                                    <th>Mouse SN</th>
                                    <th>Mouse Status</th>
                                    <th>Monitor Merk</th>
                                    <th>Monitor Model</th>
                                    <th>Monitor SN</th>
                                    <th>Monitor Status</th>
                                    <th>Monitor Size Custom</th>
                                    <th>Product Key</th>
                                    <th>COA Label</th>
                                    <th>Internet Access</th>
                                    <th>Boot</th>
                                    <th>Boot Disable</th>
                                    <th>Disk Clean</th>
                                    <th>Antivirus</th>
                                    <th>Drive</th>
                                    <th>Sticker</th>
                                    <th>Keterangan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        fetch_data()
        fetch_data2()
    });

    function fetch_data() {
        const showActionColumn = @json(auth()->user() ? (auth()->user()->role === 'admin' || auth()->user()->role === 'staff') : false);

        $('#serverlog-table').DataTable({
            aLengthMenu: [
                [50, 100, 200, -1],
                [50, 100, 200, "All"]
            ],
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('server.data2') }}",
                type: "GET"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_Row_Index', className: "text-center", orderable: false, searchable: false },
                { data: 'server', name: 'server' },
                { data: 'kebersihan', name: 'kebersihan' },
                { data: 'update_network_layout', name: 'update_network_layout' },
                { data: 'update_wiring_diagram', name: 'update_wiring_diagram' },
                { data: 'update_rack_server_layout', name: 'update_rack_server_layout' },
                { data: 'update_peripheral_layout', name: 'update_peripheral_layout' },
                { data: 'keterangan', name: 'keterangan' },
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



    function fetch_data2() {
        $('#maintenancelog-table').DataTable({
            aLengthMenu: [
                [50, 100, 200, -1],
                [50, 100, 200, "All"]
            ],
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('maintenance.data2') }}",
                type: "GET"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_Row_Index', className: "text-center", orderable: false, searchable: false },
                { data: 'tanggal', name: 'tanggal' },
                { data: 'user', name: 'user' },
                { data: 'departemen', name: 'departemen' },
                { data: 'computer_name', name: 'computer_name' },
                { data: 'ip_address', name: 'ip_address' },
                { data: 'start_time', name: 'start_time' },
                { data: 'end_time', name: 'end_time' },
                { data: 'merk', name: 'merk' },
                { data: 'model', name: 'model' },
                { data: 'sn', name: 'sn' },
                { data: 'sn_status', name: 'sn_status' },
                { data: 'processor', name: 'processor' },
                { data: 'processor_ghz', name: 'processor_ghz' },
                { data: 'processor_status', name: 'processor_status' },
                { data: 'memory_size', name: 'memory_size' },
                { data: 'memory_status', name: 'memory_status' },
                { data: 'harddisk_size', name: 'harddisk_size' },
                { data: 'harddisk_status', name: 'harddisk_status' },
                { data: 'keyboard_merk', name: 'keyboard_merk' },
                { data: 'keyboard_sn', name: 'keyboard_sn' },
                { data: 'keyboard_status', name: 'keyboard_status' },
                { data: 'mouse_merk', name: 'mouse_merk' },
                { data: 'mouse_sn', name: 'mouse_sn' },
                { data: 'mouse_status', name: 'mouse_status' },
                { data: 'monitor_merk', name: 'monitor_merk' },
                { data: 'monitor_model', name: 'monitor_model' },
                { data: 'monitor_sn', name: 'monitor_sn' },
                { data: 'monitor_status', name: 'monitor_status' },
                { data: 'monitor_size_custom', name: 'monitor_size_custom' },
                { data: 'product_key', name: 'product_key' },
                { data: 'coa_label', name: 'coa_label' },
                { data: 'internet_access', name: 'internet_access' },
                { data: 'boot', name: 'boot' },
                { data: 'bootdisable', name: 'bootdisable' },
                { data: 'diskclean', name: 'diskclean' },
                { data: 'antivirus', name: 'antivirus' },
                { data: 'drive', name: 'drive' },
                { data: 'sticker', name: 'sticker' },
                { data: 'keterangan', name: 'keterangan' },
                { data: 'action', name: 'action', className: "text-center", orderable: false, searchable: false }
            ]
        });
    }

    function checked(id) {
        Swal.fire({
            title: "Anda Yakin Sudah Meninjau Form?",
            text: "",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, saya sudah!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('dailycheck.checked') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Success!",
                            text: "Ditinjau.",
                            icon: "success"
                        }).then(() => {
                            $('#serverlog-table').DataTable().ajax.reload();
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to delete the Form.",
                            icon: "error"
                        });
                    }
                });
            }
        });
    }

    function checked2(id) {
        Swal.fire({
            title: "Anda Yakin Sudah Meninjau Form?",
            text: "",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, saya sudah!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('maintenance.checked') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Succes!",
                            text: "Ditinjau.",
                            icon: "success"
                        }).then(() => {
                            $('#maintenancelog-table').DataTable().ajax.reload();
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to delete the Form.",
                            icon: "error"
                        });
                    }
                });
            }
        });
    }


</script>
@endpush

