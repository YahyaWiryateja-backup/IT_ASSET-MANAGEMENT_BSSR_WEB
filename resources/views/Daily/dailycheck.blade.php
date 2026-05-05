@extends('layouts.main')

@section('content')
<div class="content">
    <div class="container mt-5">
        <h2>Daily Check</h2>
        <div class="card">
            <div class="card-body">
                <form id="dailycheck-form">
                    <label for="server">Pilih Server:</label>
                    <select id="server" name="server" onchange="updateLabel()">
                        <option value="JAWARA">JAWARA</option>
                        <option value="DATA CENTER">DATA CENTER</option>
                    </select>
                    <label for="date" class="col-form-label">Tanggal:</label>
                    <input type="date" name="tanggal" id="tanggal" required>
                    <h5 class="modal-title" id="insertModalLabel2">CHECKLIST HARIAN SERVER JAWARA</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="dailycheck-table" border="1">
                            <thead>
                                <tr>
                                    <th class="text-center" rowspan="2">No</th>
                                    <th rowspan="2">Kategori Pengecekan</th>
                                    <th class="text-center" colspan="2">Status</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Y</th>
                                    <th class="text-center">T</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>Kebersihan</td>
                                    <td class="text-center"><input type="checkbox" name="kebersihan" value="yes" required></td>
                                    <td class="text-center"><input type="checkbox" name="kebersihan" value="no" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>Update Network Layout</td>
                                    <td class="text-center"><input type="checkbox" name="update_network_layout" value="yes" required></td>
                                    <td class="text-center"><input type="checkbox" name="update_network_layout" value="no" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">3</td>
                                    <td>Update Wiring Diagram</td>
                                    <td class="text-center"><input type="checkbox" name="update_wiring_diagram" value="yes" required></td>
                                    <td class="text-center"><input type="checkbox" name="update_wiring_diagram" value="no" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">4</td>
                                    <td>Update Rack Server Layout</td>
                                    <td class="text-center"><input type="checkbox" name="update_rack_server_layout" value="yes" required></td>
                                    <td class="text-center"><input type="checkbox" name="update_rack_server_layout" value="no" required></td>
                                </tr>
                                <tr>
                                    <td class="text-center">5</td>
                                    <td>Update Peripheral Layout</td>
                                    <td class="text-center"><input type="checkbox" name="update_peripheral_layout" value="yes" required></td>
                                    <td class="text-center"><input type="checkbox" name="update_peripheral_layout" value="no" required></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <h4>Executive Summary</h4>
                        <textarea class="form-control" id="largeInput" name="keterangan" rows="5" required></textarea>
                    </div>
                    <button type="button" class="btn btn-primary" id="simpan">Save</button>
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
  function updateLabel() {
    var serverSelect = document.getElementById('server');
    var selectedServer = serverSelect.options[serverSelect.selectedIndex].text;
    var label = document.getElementById('insertModalLabel2');
    label.textContent = 'CHECKLIST HARIAN SERVER ' + selectedServer;
  }

  function validateForm() {
    var tanggal = document.getElementById('tanggal').value;
    if (!tanggal) {
      Swal.fire('Error!', 'Tanggal tidak boleh kosong!', 'error');
      return false;
    }

    var allCheckboxes = document.querySelectorAll('input[type="checkbox"]');
    var checkedCheckboxes = Array.from(allCheckboxes).filter(cb => cb.checked);

    var categories = ["kebersihan", "update_network_layout", "update_wiring_diagram", "update_rack_server_layout", "update_peripheral_layout"];
    for (let category of categories) {
      let yesCheckbox = document.querySelector(`input[name="${category}"][value="yes"]`);
      let noCheckbox = document.querySelector(`input[name="${category}"][value="no"]`);
      if (!yesCheckbox.checked && !noCheckbox.checked) {
        Swal.fire('Error!', `Status untuk ${category.replace(/_/g, ' ')} tidak boleh kosong`, 'error');
        return false;
      }
    }

    var keterangan = document.getElementById('largeInput').value;
    if (!keterangan) {
      Swal.fire('Error!', 'keterangan tidak boleh kosong!', 'error');
      return false;
    }
    return true;
  }

  $(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#simpan').click(function() {
        if (!validateForm()) {
            return;
        }

        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda ingin meninjau ulang data sebelum disimpan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, tinjau ulang',
            cancelButtonText: 'Tidak, simpan saja'
        }).then((result) => {
            var formData = $('#dailycheck-form').serialize();
            var storeUrl = result.isConfirmed ? '{{ route("dailycheck.store2") }}' : '{{ route("dailycheck.store") }}';

            $.ajax({
                url: storeUrl,
                type: 'POST',
                data: formData,
                xhrFields: {
                    responseType: 'blob'
                },
                success: function(response) {
                    var blob = new Blob([response], { type: 'application/pdf' });
                    var url = window.URL.createObjectURL(blob);
                    window.open(url, '_blank');

                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route("dailycheck.store") }}',
                            type: 'POST',
                            data: formData,
                            success: function() {
                                Swal.fire(
                                    'Sukses!',
                                    'Data telah disimpan.',
                                    'success'
                                );
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Terjadi kesalahan saat menyimpan data.',
                                    'error'
                                );
                            }
                        });
                    } else {
                        Swal.fire(
                            'Sukses!',
                            'Data telah disimpan.',
                            'success'
                        );
                    }
                },
                error: function(xhr) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        response = { message: "Unexpected error occurred", error: xhr.responseText };
                    }
                    Swal.fire(
                        'Error!',
                        response.message + '<br>' + response.error,
                        'error'
                    );
                }
            });
        });
    });

});
</script>
@endpush
