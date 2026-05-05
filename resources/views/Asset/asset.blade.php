@extends('layouts.main')

@section('content')
<div class="content">
    <h2>Asset Departement</h2>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    @auth
                        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#insertModal">
                                Add Asset
                            </button>                      
                            <a href="{{ route('asset.import') }}" class="btn btn-primary">
                                Import Asset
                            </a>
                        @endif
                    @endauth
                    <div class="table-responsive">
                        <table class="table table-striped-bordered" id="asset-table" >
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Asset</th>
                                    <th>Kode SN</th>
                                    <th>Nama Barang</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>User</th>
                                    <th>Opu</th>
                                    <th>Lokasi</th>
                                    <th>Departemen</th>
                                    <th>Keterangan</th>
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
                <div class="card-footer">
                <hr>
                <div class="stats">
                    <i class="fa fa-history"></i> Made By Yahya W.S
                </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="insertyModalLabel" aria-hidden="true">   
        <div class="modal-dialog" role="document">            
            <div class="modal-content">
                <div class="modal-header"> 
                <h5 class="modal-title" id="insertModalLabel">Edit Asset</h5> 
                <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">   
                    <span aria-hidden="true">&times;</span> 
                </button>          
                </div>
                <div class="modal-body">
                    <form class="was-validated" id="edit" method="post" action="{{ route('asset.edit') }}">
                        @csrf
                        <input type="hidden" id="edit_id" name="edit_id">
                        <div class="form-group">     
                            <label for="edit_no_asset" class="col-form-label">Nomor Asset:</label>
                            <input type="text" class="form-control" id="edit_no_asset" name="edit_no_asset" placeholder="Nomor Asset" required>  
                        </div> 
                        <div class="form-group">     
                            <label for="edit_kode_sn" class="col-form-label">Kode SN:</label>
                            <input type="text" class="form-control" id="edit_kode_sn" name="edit_kode_sn" placeholder="Kode SN" required>  
                        </div> 
                        <div class="form-group">     
                            <label for="edit_nama_barang" class="col-form-label">Nama Barang:</label>
                            <input type="text" class="form-control" id="edit_nama_barang" name="edit_nama_barang" placeholder="Nama Barang" required>  
                        </div> 
                        <div class="form-group">     
                            <label for="edit_jenis" class="col-form-label">Jenis:</label>
                            <input type="text" class="form-control" id="edit_jenis" name="edit_jenis" placeholder="Jenis" required>  
                        </div> 
                        <div class="form-group">     
                            <label for="edit_status" class="col-form-label">Status:</label>
                            <input type="text" class="form-control" id="edit_status" name="edit_status" placeholder="Status" required>  
                        </div> 
                        <div class="form-group">     
                            <label for="edit_user" class="col-form-label">User:</label>
                            <input type="text" class="form-control" id="edit_user" name="edit_user" placeholder="User" required>  
                        </div> 
                        <div class="form-group">     
                            <label for="edit_opu" class="col-form-label">Opu:</label>
                            <input type="text" class="form-control" id="edit_opu" name="edit_opu" placeholder="Opu" required>  
                        </div> 
                        <div class="form-group">
                            <label for="edit_lokasi" class="col-form-label">Lokasi:</label>
                            <select class="form-control" id="edit_lokasi" name="edit_lokasi" required>
                                <option value="">---Pilih Lokasi---</option>
                                <option value="BKN">BKN</option>
                                <option value="BTH">BTH</option>
                            </select>
                        </div>
                        <div class="form-group">     
                            <label for="edit_departemen" class="col-form-label">Departemen:</label>
                            <input type="text" class="form-control" id="edit_departemen" name="edit_departemen" placeholder="Departemen" required>  
                        </div>
                        <div class="form-group">
                            <label for="edit_keterangan" class="col-form-label">Keterangan:</label>
                            <input type="text" class="form-control" id="edit_keterangan" name="edit_keterangan" placeholder="Keterangan" required>
                        </div>
                        <div class="form-group">     
                            <label for="edit_tanggal" class="col-form-label">Tanggal:</label>
                            <input type="date" class="form-control" id="edit_tanggal" name="edit_tanggal" placeholder="Tanggal" required>  
                        </div> 
                        <button type="submit" class="btn btn-primary" id="update">Update</button>
                        
                        <div class="form-group">
                            <input type="hidden" name="created_by_user_id" value="{{ auth()->user()->id }}">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="insertModal" tabindex="-1" role="dialog" aria-labelledby="insertModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header"> 
                <h5 class="modal-title" id="insertModalLabel">Add Asset</h5> 
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">   
                    <span aria-hidden="true">&times;</span> 
                </button>              
                </div>
                <div class="modal-body">
                    <form class="was-validated" id="insert" method="post" action="{{ route('asset.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="no_asset" class="col-form-label">Nomor Asset:</label>
                            <input type="text" class="form-control" id="no_asset" name="no_asset" placeholder="Asset/IT-BSSR/MM/YY/NIK/XXXX" value="Asset/IT-BSSR/MM/YY/NIK/XXXX" readonly>
                        </div>
                        <div class="form-group">
                            <label for="kode_sn" class="col-form-label">Kode SN:</label>
                            <input type="text" class="form-control" id="kode_sn" name="kode_sn" placeholder="Kode SN" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_barang" class="col-form-label">Nama Barang:</label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis" class="col-form-label">Jenis:</label>
                            <input type="text" class="form-control" id="jenis" name="jenis" placeholder="Jenis" required>
                        </div>
                        <div class="form-group">
                            <label for="status" class="col-form-label">Status:</label>
                            <input type="text" class="form-control" id="status" name="status" placeholder="Status" required>
                        </div>
                        <div class="form-group">
                            <label for="user" class="col-form-label">User:</label>
                            <select class="form-control" id="user" name="user" required>
                                <option value="">Pilih User</option>
                            </select>
                        </div>
                        <!-- <div class="form-group">
                            <label for="opu" class="col-form-label">Opu:</label>
                            <input type="text" class="form-control" id="opu" name="opu" placeholder="Opu" required>
                        </div> -->
                        <div class="form-group">
                            <label for="opu" class="col-form-label">Opu:</label>
                            <select class="form-control" id="opu" name="opu" required>
                                <option value="">---Pilih OPU---</option>
                                <option value="BSSR">BSSR</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="lokasi" class="col-form-label">Lokasi:</label>
                            <select class="form-control" id="lokasi" name="lokasi" required>
                                <option value="">---Pilih Lokasi---</option>
                                <option value="BKN">BKN</option>
                                <option value="BTH">BTH</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="departemen" class="col-form-label">Departemen:</label>
                            <input type="text" class="form-control" id="departemen" name="departemen" placeholder="Departemen" readonly>
                        </div>
                        <div class="form-group">
                            <label for="keterangan" class="col-form-label">Keterangan:</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="keterangan" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal" class="col-form-label">Tanggal:</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" placeholder="Tanggal" required>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="created_by_user_id" value="{{ auth()->user()->id }}">
                        </div>
                        <button type="submit" class="btn btn-primary" id="simpan">Save</button>
                    </form>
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
        $.ajax({
            type: "GET",
            url: "{{ route('karyawan.search') }}",
            dataType: 'JSON',
            success: function(response) {
                $("#user").empty();
                $("#user").append('<option value="">---Pilih Karyawan---</option>');
                
                $.each(response, function(index, data) {
                
                    $("#user").append('<option value="' + data['nama'] + '" data-departemen="' + data['departemen'] + '">' + data['nama'] + '</option>');
                });
            }
        });

        
        $("#user").change(function() {
            var selectedName = $(this).val();
            var selectedDepartemen = $(this).find("option:selected").attr("data-departemen");

            $("#departemen").val(selectedDepartemen);

            $.ajax({
                type: "GET",
                url: "{{ route('karyawan.search') }}",
                dataType: 'JSON',
                success: function(response) {
                    var currentDate = new Date();
                    var month = currentDate.getMonth() + 1;
                    var year = currentDate.getFullYear();

                    
                    var selectedEmployees = response.filter(function(employee) {
                        return employee.nama === selectedName;
                    });

                    
                    if (selectedEmployees.length > 0) {
                        
                        generateUniqueNumber(month, year, selectedEmployees[0].nik);
                    } else {
                        resetAssetNumber();
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                }
            });
        });

        function generateUniqueNumber(month, year, nik) {
            $.ajax({
                type: "GET",
                url: "{{ route('asset.generate') }}",
                dataType: 'JSON',
                success: function(response) {
                    var uniqueNumber = response.unique_number;

                    
                    var formattedNoAsset = "Asset/IT-BSSR/" + month + "/" + year + "/" + nik + "/" + uniqueNumber.toString().padStart(4, '0');
                    $("#no_asset").val(formattedNoAsset);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                }
            });
        }
        function resetAssetNumber() {
            $("#no_asset").val("Asset/IT-BSSR/MM/YYYY/NIK");
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function clearFormInputs() {////////
            $('#insertModal').find('input, select, textarea').val('');////////
        }////////

        $("#insert").on('submit', function(e){
            e.preventDefault();
            $("#simpan").html('Processing...').attr('disabled','disabled');
            var link = $("#insert").attr('action');

            $.ajax({
                url: link,
                type: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response){
                    $("#simpan").html('Save').removeAttr('disabled');
                    $('input').val('');
                    $('body').removeClass('modal-open');
                    $('#insertModal').removeClass('show'); ////////
                    $('.modal-backdrop').remove();
                    clearFormInputs();
                    fetch_data();
                    alert("data berhasil disimpan!");
                },
                error: function(response){
                    $("#simpan").html('Save').removeAttr('disabled');
                    alert(response.responseText);
                }
            });
        });
        

        $("#edit").on('submit', function(e) {
            e.preventDefault();
            $("#update").html('Processing...').attr('disabled', 'disabled');
            var link = $("#edit").attr('action');

            $.ajax({
                url: link,
                type: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    $("#update").html('Update').removeAttr('disabled');
                    $('input').val('');
                    $('#editModal').modal('hide');
                    $('body').removeClass('modal-open');
                    $('.modal-backdrop').remove();
                    fetch_data();
                    alert("data berhasil diupdate!");
                },
                error: function(response) {
                    $("#update").html('Update').removeAttr('disabled');
                    alert(response.responseText);
                }
            });
        });

        $(document).ajaxComplete(function(event, xhr, settings) {
            if (xhr.getResponseHeader('csrf-token')) {
                $('meta[name="csrf-token"]').attr('content', xhr.getResponseHeader('csrf-token'));
            }
        });

        fetch_data();
    });

    function fetch_data() {

        const showActionColumn = @json(auth()->user() ? (auth()->user()->role === 'admin' || auth()->user()->role === 'staff') : false);

        $('#asset-table').DataTable({
            aLengthMenu: [
                [50, 100, 200, -1],
                [50, 100, 200, "All"]
            ],
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('asset.data') }}",
                type: "GET"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_Row_Index', className: "text-center", orderable: false, searchable: false },
                { data: 'no_asset', name: 'no_asset' },
                { data: 'kode_sn', name: 'kode_sn' },
                { data: 'nama_barang', name: 'nama_barang' },
                { data: 'jenis', name: 'jenis' },
                { data: 'status', name: 'status' },
                { data: 'user', name: 'user' },
                { data: 'opu', name: 'opu' },
                { data: 'lokasi', name: 'lokasi' },
                { data: 'departemen', name: 'departemen' },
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

    function edit(id) {
        $.ajax({
            type: "POST",
            url: "{{ route('asset.get') }}",
            data: {
                "_token": "{{ csrf_token() }}",
                id: id
            },
            dataType: 'JSON',
            success: function(res) {
                $('#edit_id').val(res[0].id);
                $('#edit_no_asset').val(res[0].no_asset);
                $('#edit_kode_sn').val(res[0].kode_sn);
                $('#edit_nama_barang').val(res[0].nama_barang);
                $('#edit_jenis').val(res[0].jenis);
                $('#edit_status').val(res[0].status);
                $('#edit_user').val(res[0].user);
                $('#edit_opu').val(res[0].opu);
                $('#edit_lokasi').val(res[0].lokasi);
                $('#edit_departemen').val(res[0].departemen);
                $('#edit_keterangan').val(res[0].keterangan);
                $('#edit_tanggal').val(res[0].tanggal);
                $('#editModal').modal('show');
            }
        });
    }

    function edit2(id) {
        Swal.fire({
            title: "Anda Yakin Ingin Menghapus Asset?",
            text: "Menghapus Asset Permanen",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('asset.destroy') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Asset telah terhapus.",
                            icon: "success"
                        }).then(() => {
                            $('#asset-table').DataTable().ajax.reload();
                            // fetch_data();
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to delete the asset.",
                            icon: "error"
                        });
                    }
                });
            }
        });
    }
    
    function closeModal()
    {
        $('.modal').modal('hide');
    }
</script>
@endpush
