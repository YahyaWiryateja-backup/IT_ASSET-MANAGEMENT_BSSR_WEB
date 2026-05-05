
@extends('layouts.main')

@section('content')
<div class="content">
    <div class="row">
        <div class="col">
            <h2>Daily Check History</h2>
            <div class="card">
                <div class="card-body">
                    <h3>Server</h3>
                    <div class="table-responsive">
                        <table class="table table-striped-bordered" id="server-table">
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
                        <table class="table table-striped-bordered" id="maintenance-table">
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
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Maintenance Record</h5>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">   
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_id" name="id">
                        <div class="form-group">
                            <label for="edit_tanggal">Tanggal</label>
                            <input type="date" class="form-control" id="edit_tanggal" name="tanggal">
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_user">User</label>
                            <input type="text" class="form-control" id="edit_user" name="user">
                        </div>

                        <div class="form-group">
                            <label for="edit_departemen">Departemen</label>
                            <input type="text" class="form-control" id="edit_departemen" name="departemen">
                        </div>

                        <div class="form-group">
                            <label for="edit_computer_name">Computer Name</label>
                            <input type="text" class="form-control" id="edit_computer_name" name="computer_name">
                        </div>

                        <div class="form-group">
                            <label for="edit_ip_address">IP Address</label>
                            <input type="text" class="form-control" id="edit_ip_address" name="ip_address">
                        </div>

                        <div class="form-group">
                            <label for="edit_start_time">Start Time</label>
                            <input type="time" class="form-control" id="edit_start_time" name="start_time">
                        </div>

                        <div class="form-group">
                            <label for="edit_end_time">End Time</label>
                            <input type="time" class="form-control" id="edit_end_time" name="end_time">
                        </div>

                        <div class="form-group">
                            <label for="edit_merk">Merk</label>
                            <input type="text" class="form-control" id="edit_merk" name="merk">
                        </div>

                        <div class="form-group">
                            <label for="edit_model">Model</label>
                            <input type="text" class="form-control" id="edit_model" name="model">
                        </div>

                        <div class="form-group">
                            <label for="edit_sn">SN</label>
                            <input type="text" class="form-control" id="edit_sn" name="sn">
                        </div>

                        <div class="form-group">
                            <label for="edit_sn_status">SN Status</label>
                            <select class="form-control" id="edit_sn_status" name="sn_status">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_processor">Processor</label>
                            <input type="text" class="form-control" id="edit_processor" name="processor">
                        </div>

                        <div class="form-group">
                            <label for="edit_processor_ghz">Processor GHz</label>
                            <input type="text" class="form-control" id="edit_processor_ghz" name="processor_ghz">
                        </div>

                        <div class="form-group">
                            <label for="edit_processor_status">Processor Status</label>
                            <select class="form-control" id="edit_processor_status" name="processor_status">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_memory_size">Memory Size</label>
                            <input type="text" class="form-control" id="edit_memory_size" name="memory_size">
                        </div>

                        <div class="form-group">
                            <label for="edit_memory_status">Memory Status</label>
                            <select class="form-control" id="edit_memory_status" name="memory_status">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_harddisk_size">Harddisk Size</label>
                            <input type="text" class="form-control" id="edit_harddisk_size" name="harddisk_size">
                        </div>

                        <div class="form-group">
                            <label for="edit_harddisk_status">Harddisk Status</label>
                            <select class="form-control" id="edit_harddisk_status" name="harddisk_status">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_keyboard_merk">Keyboard Merk</label>
                            <input type="text" class="form-control" id="edit_keyboard_merk" name="keyboard_merk">
                        </div>

                        <div class="form-group">
                            <label for="edit_keyboard_sn">Keyboard SN</label>
                            <input type="text" class="form-control" id="edit_keyboard_sn" name="keyboard_sn">
                        </div>

                        <div class="form-group">
                            <label for="edit_keyboard_status">Keyboard Status</label>
                            <select class="form-control" id="edit_keyboard_status" name="keyboard_status">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_mouse_merk">Mouse Merk</label>
                            <input type="text" class="form-control" id="edit_mouse_merk" name="mouse_merk">
                        </div>

                        <div class="form-group">
                            <label for="edit_mouse_sn">Mouse SN</label>
                            <input type="text" class="form-control" id="edit_mouse_sn" name="mouse_sn">
                        </div>

                        <div class="form-group">
                            <label for="edit_mouse_status">Mouse Status</label>
                            <select class="form-control" id="edit_mouse_status" name="mouse_status">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_monitor_merk">Monitor Merk</label>
                            <input type="text" class="form-control" id="edit_monitor_merk" name="monitor_merk">
                        </div>

                        <div class="form-group">
                            <label for="edit_monitor_model">Monitor Model</label>
                            <input type="text" class="form-control" id="edit_monitor_model" name="monitor_model">
                        </div>

                        <div class="form-group">
                            <label for="edit_monitor_sn">Monitor SN</label>
                            <input type="text" class="form-control" id="edit_monitor_sn" name="monitor_sn">
                        </div>

                        <div class="form-group">
                            <label for="edit_monitor_status">Monitor Status</label>
                            <select class="form-control" id="edit_monitor_status" name="monitor_status">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_monitor_size_custom">Monitor Size Custom</label>
                            <input type="text" class="form-control" id="edit_monitor_size_custom" name="monitor_size_custom">
                        </div>

                        <div class="form-group">
                            <label for="edit_product_key">Product Key</label>
                            <input type="text" class="form-control" id="edit_product_key" name="product_key">
                        </div>

                        <div class="form-group">
                            <label for="edit_coa_label">COA Label</label>
                            <input type="text" class="form-control" id="edit_coa_label" name="coa_label">
                        </div>

                        <div class="form-group">
                            <label for="edit_internet_access">Internet Access</label>
                            <select class="form-control" id="edit_internet_access" name="internet_access">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_boot">Boot</label>
                            <select class="form-control" id="edit_boot" name="boot">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_bootdisable">Boot Disable</label>
                            <select class="form-control" id="edit_bootdisable" name="bootdisable">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_diskclean">Disk Clean</label>
                            <select class="form-control" id="edit_diskclean" name="diskclean">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_antivirus">Antivirus</label>
                            <select class="form-control" id="edit_antivirus" name="antivirus">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_drive">Drive</label>
                            <select class="form-control" id="edit_drive" name="drive">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_sticker">Sticker</label>
                            <select class="form-control" id="edit_sticker" name="sticker">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_keterangan">Keterangan</label>
                            <textarea class="form-control" id="edit_keterangan" name="keterangan"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModalServer" tabindex="-1" role="dialog" aria-labelledby="editModalServer" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalServer">Edit Daily Check</h5>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">   
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editFormServer" method="POST" action="{{ route('dailycheck.update') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_id2" name="id">
                        <div class="form-group">
                            <label for="server">Server</label>
                            <input type="text" class="form-control" id="edit_server" name="server">
                        </div>

                        <div class="form-group">
                            <label for="kebersihan">Kebersihan</label>
                            <select class="form-control" id="edit_kebersihan" name="kebersihan">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="update_network_layout">Update Network Layout</label>
                            <select class="form-control" id="edit_update_network_layout" name="update_network_layout">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="update_wiring_diagram">Update Wiring Diagram</label>
                            <select class="form-control" id="edit_update_wiring_diagram" name="update_wiring_diagram">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="update_rack_server_layout">Update Rack Server Layout</label>
                            <select class="form-control" id="edit_update_rack_server_layout" name="update_rack_server_layout">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="update_peripheral_layout">Update Peripheral Layout</label>
                            <select class="form-control" id="edit_update_peripheral_layout" name="update_peripheral_layout">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <input type="text" class="form-control" id="edit_keterangan2" name="keterangan">
                        </div>

                        <div class="form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" class="form-control" id="edit_tanggal2" name="tanggal">
                        </div>
                        <button type="submit" class="btn btn-primary" id="update">Save</button>
                    </form>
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
        fetch_data();
        fetch_data2()
    });

    function closeModal()
    {
        $('.modal').modal('hide');
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function makePDF2(id) {
        const url = '/server/pdf/' + id;
        window.open(url, '_blank');
    }
    
    function fetch_data() {

        const showActionColumn = @json(auth()->user() ? (auth()->user()->role === 'admin' || auth()->user()->role === 'staff') : false);

        $('#server-table').DataTable({
            aLengthMenu: [
                [50, 100, 200, -1],
                [50, 100, 200, "All"]
            ],
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('server.data') }}",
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
        $('#maintenance-table').DataTable({
            aLengthMenu: [
                [50, 100, 200, -1],
                [50, 100, 200, "All"]
            ],
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('maintenance.data') }}",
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


    function edit(id) {
        $.ajax({
            url: '/maintenance/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_id').val(data.id);
                $('#edit_tanggal').val(data.tanggal);
                $('#edit_user').val(data.user);
                $('#edit_departemen').val(data.departemen);
                $('#edit_computer_name').val(data.computer_name);
                $('#edit_ip_address').val(data.ip_address);
                $('#edit_start_time').val(data.start_time);
                $('#edit_end_time').val(data.end_time);
                $('#edit_merk').val(data.merk);
                $('#edit_model').val(data.model);
                $('#edit_sn').val(data.sn);
                $('#edit_sn_status').val(data.sn_status);
                $('#edit_processor').val(data.processor);
                $('#edit_processor_ghz').val(data.processor_ghz);
                $('#edit_processor_status').val(data.processor_status);
                $('#edit_memory_size').val(data.memory_size);
                $('#edit_memory_status').val(data.memory_status);
                $('#edit_harddisk_size').val(data.harddisk_size);
                $('#edit_harddisk_status').val(data.harddisk_status);
                $('#edit_keyboard_merk').val(data.keyboard_merk);
                $('#edit_keyboard_sn').val(data.keyboard_sn);
                $('#edit_keyboard_status').val(data.keyboard_status);
                $('#edit_mouse_merk').val(data.mouse_merk);
                $('#edit_mouse_sn').val(data.mouse_sn);
                $('#edit_mouse_status').val(data.mouse_status);
                $('#edit_monitor_merk').val(data.monitor_merk);
                $('#edit_monitor_model').val(data.monitor_model);
                $('#edit_monitor_sn').val(data.monitor_sn);
                $('#edit_monitor_status').val(data.monitor_status);
                $('#edit_monitor_size_custom').val(data.monitor_size_custom);
                $('#edit_product_key').val(data.product_key);
                $('#edit_coa_label').val(data.coa_label);
                $('#edit_internet_access').val(data.internet_access);
                $('#edit_boot').val(data.boot);
                $('#edit_bootdisable').val(data.bootdisable);
                $('#edit_diskclean').val(data.diskclean);
                $('#edit_antivirus').val(data.antivirus);
                $('#edit_drive').val(data.drive);
                $('#edit_sticker').val(data.sticker);
                $('#edit_keterangan').val(data.keterangan);
                $('#editModal').modal('show');
            },
            error: function(xhr) {
                console.error("Error fetching data:", xhr);
      
            }
        });
    }


    $('#editForm').on('submit', function(e) {
        e.preventDefault();  

        var formData = $(this).serialize();  

        $.ajax({
            url: '/maintenance/' + $('#edit_id').val(),  
            type: 'PUT',  
            data: formData, 
            success: function(response) {
                $('#editModal').modal('hide'); 
                $('#maintenance-table').DataTable().ajax.reload();  
          
                alert('Data updated successfully!');
            },
            error: function(xhr) {
                console.error("Error saving data:", xhr);
         
                alert('Failed to update data. Please try again.');
            }
        });
    });


    function edit2(id) {
        $.ajax({
            url: '/dailycheck/' + id + '/edit',
            method: 'GET',
            success: function(response) {
                $('#edit_id2').val(response.id);
                $('#edit_server').val(response.server);
                $('#edit_kebersihan').val(response.kebersihan);
                $('#edit_update_network_layout').val(response.update_network_layout);
                $('#edit_update_wiring_diagram').val(response.update_wiring_diagram);
                $('#edit_update_rack_server_layout').val(response.update_rack_server_layout);
                $('#edit_update_peripheral_layout').val(response.update_peripheral_layout);
                $('#edit_keterangan2').val(response.keterangan);
                $('#edit_tanggal2').val(response.tanggal);
                $('#editModalServer').modal('show');
            },
            error: function(response) {
                alert('Failed to retrieve data.');
            }
        });
    }

    $('#editFormServer').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("dailycheck.update") }}',
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#editModalServer').modal('hide');
                    $('#server-table').DataTable().ajax.reload();
                    Swal.fire('Success', 'Data updated successfully', 'success');
                } else {
                    Swal.fire('Error', 'Failed to update data', 'error');
                }
            },
            error: function(response) {
                Swal.fire('Error', 'Failed to update data', 'error');
            }
        });
    });



    function deletemaintenance(id) {
        Swal.fire({
            title: "Anda Yakin Ingin Menghapus Form?",
            text: "Menghapus Form Permanen",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('maintenance.destroy') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Form telah terhapus.",
                            icon: "success"
                        }).then(() => {
                            $('#maintenance-table').DataTable().ajax.reload();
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

    function deletedailycheck(id) {
        Swal.fire({
            title: "Anda Yakin Ingin Menghapus Form?",
            text: "Menghapus Form Permanen",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('dailycheck.destroy') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Form telah terhapus.",
                            icon: "success"
                        }).then(() => {
                            $('#server-table').DataTable().ajax.reload();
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


