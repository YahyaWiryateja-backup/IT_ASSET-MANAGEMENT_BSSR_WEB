<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Check Server PDF</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; }
        .text-center { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 5px; }
        .keterangan-box { border: 1px solid black; padding: 10px; height: 150px; }
        .signature { width: 45%; display: inline-block; text-align: center; margin-top: 50px; }
        .signature-line { border-top: 1px solid black; margin-top: 50px; width: 60%; margin-left: auto; margin-right: auto; }
    </style>
</head>
<body>
    <h3>CHECKLIST HARIAN SERVER {{ $server }}</h3>
    <p>PT BARAMULTI SUKSESSARANA</p>
    <p>Date: {{ $date }}</p>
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
                @foreach ($checklist as $item)
                    <tr>
                        <td class="text-center">{{ $item['no'] }}</td>
                        <td>{{ $item['kategori'] }}</td>
                        <td class="text-center">{{ $item['status'] == 'yes' ? '✔' : '' }}</td>
                        <td class="text-center">{{ $item['status'] == 'no' ? '✔' : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        <h4>Executive Summary</h4>
        <div class="keterangan-box">
            <p>{{ $keterangan }}</p>
        </div>
    </div>
    <div class="signature">
        <p>Checked By:</p>
        <div class="signature-line"></div>
        <p>IT STAFF</p>
    </div>
    <div class="signature">
        <p>Known By:</p>
        <div class="signature-line"></div>
        <p>IT SUPERVISOR</p>
    </div>
</body>
</html>
