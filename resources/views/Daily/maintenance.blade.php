@extends('layouts.main')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="content">
    <div class="container mt-5">
        <h2>Preventive Maintenance Form</h2>
        <div class="card">
            <div class="card-body">
                <form id="maintenance-form" method="POST" action="{{ route('maintenance.store') }}">
                    @csrf
                    <h4>Personal Computer/Laptop</h4>
                    <table class="table table-bordered" border="2">
                        <tbody>
                            <tr>
                                <td>Tanggal</td>
                                <td><input type="date" class="form-control" name="tanggal" required></td>
                            </tr>
                            <tr>
                                <td>Nama User</td>
                                <td><input type="text" class="form-control" name="user" required></td>
                                <td>Site/Departement</td>
                                <td><input type="text" class="form-control" name="departemen" required></td>
                            </tr>
                            <tr>
                                <td>Computer Name</td>
                                <td><input type="text" class="form-control" name="computer_name" required></td>
                                <td>IP Address</td>
                                <td><input type="text" class="form-control" name="ip_address"></td>
                            </tr>
                            <tr>
                                <td>Start Time</td>
                                <td><input type="time" class="form-control" name="start_time"></td>
                                <td>End Time</td>
                                <td><input type="time" class="form-control" name="end_time"></td>
                            </tr>
                            <tr>
                                <td>Merk</td>
                                <td><input type="text" class="form-control" name="merk"></td>
                                <td>Model</td>
                                <td><input type="text" class="form-control" name="model"></td>
                            </tr>
                            <tr>
                                <td>S/N</td>
                                <td><input type="text" class="form-control" name="sn"></td>
                                <td>Baik</td>
                                <td><input type="radio" name="sn_status" value="baik"></td>
                                <td>Rusak</td>
                                <td><input type="radio" name="sn_status" value="rusak"></td>
                            </tr>
                            <tr>
                                <td>Processor</td>
                                <td>
                                    <input type="radio" name="processor" value="intel"> Intel
                                    <input type="radio" name="processor" value="amd"> AMD
                                    <input type="text" class="form-control mt-2" name="processor_ghz" placeholder="GHz">
                                </td>
                                <td>Baik</td>
                                <td><input type="radio" name="processor_status" value="baik"></td>
                                <td>Rusak</td>
                                <td><input type="radio" name="processor_status" value="rusak"></td>
                            </tr>
                            <tr>
                                <td>Memory</td>
                                <td>
                                    <input type="text" class="form-control mt-2" name="memory_size" placeholder="... GB">
                                </td>
                                <td>Baik</td>
                                <td><input type="radio" name="memory_status" value="baik"></td>
                                <td>Rusak</td>
                                <td><input type="radio" name="memory_status" value="rusak"></td>
                            </tr>
                            <tr>
                                <td>Harddisk</td>
                                <td>
                                    <input type="text" class="form-control mt-2" name="harddisk_size" placeholder="... GB">
                                </td>
                                <td>Baik</td>
                                <td><input type="radio" name="harddisk_status" value="baik"></td>
                                <td>Rusak</td>
                                <td><input type="radio" name="harddisk_status" value="rusak"></td>
                            </tr>
                            <tr>
                                <td>Keyboard Merk</td>
                                <td><input type="text" class="form-control" name="keyboard_merk"></td>
                                <td>S/N</td>
                                <td><input type="text" class="form-control" name="keyboard_sn"></td>
                                <td>Baik</td>
                                <td><input type="radio" name="keyboard_status" value="baik"></td>
                                <td>Rusak</td>
                                <td><input type="radio" name="keyboard_status" value="rusak"></td>
                            </tr>
                            <tr>
                                <td>Mouse Merk</td>
                                <td><input type="text" class="form-control" name="mouse_merk"></td>
                                <td>S/N</td>
                                <td><input type="text" class="form-control" name="mouse_sn"></td>
                                <td>Baik</td>
                                <td><input type="radio" name="mouse_status" value="baik"></td>
                                <td>Rusak</td>
                                <td><input type="radio" name="mouse_status" value="rusak"></td>
                            </tr>
                            <tr>
                                <td>Monitor Merk</td>
                                <td><input type="text" class="form-control" name="monitor_merk"></td>
                                <td>Model</td>
                                <td><input type="text" class="form-control" name="monitor_model"></td>
                                <td>S/N</td>
                                <td><input type="text" class="form-control" name="monitor_sn"></td>
                                <td>Baik</td>
                                <td><input type="radio" name="monitor_status" value="baik"></td>
                                <td>Rusak</td>
                                <td><input type="radio" name="monitor_status" value="rusak"></td>
                            </tr>
                            <tr>
                                <td>Monitor Size</td>
                                <td>
                                    <input type="text" class="form-control mt-2" name="monitor_size_custom" placeholder="... inch">
                                </td>
                            </tr>
                            <tr>
                                <td>Product Key</td>
                                <td><input type="text" class="form-control" name="product_key"></td>
                                <td>COA Label</td>
                                <td><input type="text" class="form-control" name="coa_label"></td>
                            </tr>
                            <tr>
                                <td>Internet Access</td>
                                <td>
                                    <input type="radio" name="internet_access" value="yes"> YES
                                    <input type="radio" name="internet_access" value="no"> NO
                                </td>
                            </tr>
                            <tr>
                                <td>Boot order hanya melalui HDD.</td>
                                <td>
                                    <input type="radio" name="boot" value="yes"> YES
                                    <input type="radio" name="boot" value="no"> NO
                                </td>
                            </tr>
                            <tr>
                                <td>Menu boot order di-disable</td>
                                <td>
                                    <input type="radio" name="bootdisable" value="yes"> YES
                                    <input type="radio" name="bootdisable" value="no"> NO
                                </td>
                            </tr>
                            <tr>
                                <td>Melakukan Disk Clean Up Drive C dan D</td>
                                <td>
                                    <input type="radio" name="diskclean" value="yes"> YES
                                    <input type="radio" name="diskclean" value="no"> NO
                                </td>
                            </tr>
                            <tr>
                                <td>Melakukan check antivirus pada komputer</td>
                                <td>
                                    <input type="radio" name="antivirus" value="yes"> YES
                                    <input type="radio" name="antivirus" value="no"> NO
                                </td>
                            </tr>
                            <tr>
                                <td>Memastikan space HDD drive C dan D yang tersisa masing-masing drive min.10%</td>
                                <td>
                                    <input type="radio" name="drive" value="yes"> YES
                                    <input type="radio" name="drive" value="no"> NO
                                </td>
                            </tr>
                            <tr>
                                <td>Memberikan Label dan meng-update tanggal maintenance dalam sticker</td>
                                <td>
                                    <input type="radio" name="sticker" value="yes"> YES
                                    <input type="radio" name="sticker" value="no"> NO
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <h4>Remarks</h4>
                    <textarea class="form-control" id="largeInput" name="keterangan" rows="5" required></textarea>
                    <button type="submit" class="btn btn-primary" id="simpan">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
.text-center {
    text-align: center;
}
#simpan {
    float: right;
}
.text-center input[type="checkbox"] {
    display: block;
    margin: auto;
}
.btn-primary {
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-primary i {
    margin-right: 5px;
}
</style>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#simpan').click(function(event) {
            event.preventDefault();
            var formData = $('#maintenance-form').serialize();

            Swal.fire({
                title: 'tinjau ulang',
                text: "Apakah ingin ditinjau ulang?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, saya nanti akan tinjau ulang!',
                cancelButtonText: 'tidak, simpan saja'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("maintenance.store2") }}',
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            if (response.status) {
                                $.ajax({
                                    url: '{{ route("maintenance.store") }}',
                                    type: 'POST',
                                    data: formData,
                                    success: function(response) {
                                        if (response.status) {
                                            Swal.fire('Success!', response.message, 'success').then(() => {
                                                window.open('{{ url("/maintenance") }}/' + response.id, '_blank');
                                            });
                                        } else {
                                            Swal.fire('Error!', response.message, 'error');
                                        }
                                    },
                                    error: function(xhr) {
                                        var errors = xhr.responseJSON.errors;
                                        var errorMessages = '';
                                        for (var field in errors) {
                                            errorMessages += errors[field].join('<br>') + '<br>';
                                        }
                                        Swal.fire('Validation Error!', errorMessages, 'error');
                                    }
                                });
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            var errors = xhr.responseJSON.errors;
                            var errorMessages = '';
                            for (var field in errors) {
                                errorMessages += errors[field].join('<br>') + '<br>';
                            }
                            Swal.fire('Validation Error!', errorMessages, 'error');
                        }
                    });
                } else {  
                    $.ajax({
                        url: '{{ route("maintenance.store") }}',
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            if (response.status) {
                                Swal.fire('Success!', response.message, 'success').then(() => {
                                    window.open('{{ url("/maintenance") }}/' + response.id, '_blank');
                                });
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            var errors = xhr.responseJSON.errors;
                            var errorMessages = '';
                            for (var field in errors) {
                                errorMessages += errors[field].join('<br>') + '<br>';
                            }
                            Swal.fire('Validation Error!', errorMessages, 'error');
                        }
                    });
                }
            });
        });
    });
});
</script>
@endpush
