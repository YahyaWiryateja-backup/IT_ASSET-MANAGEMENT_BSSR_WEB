<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Preventive Maintenance Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            min-height: 100vh;
            position: relative;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 5px;
            text-align: left;
        }

        .section-title {
            background-color: #f2f2f2;
            padding: 5px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .remarks {
            border: 1px solid black;
            padding: 10px;
            margin-bottom: 80px;
            min-height: 100px;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: calc(100% - 20px);
            box-sizing: border-box;
        }

        .signature div {
            width: 200px;
            text-align: center;
        }

        /* Styles for centered checkboxes */
        .checkbox-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .checkbox-container input[type="checkbox"] {
            margin-right: 2px;
            transform: scale(1.2);
            margin: 0 auto;
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>PREVENTIVE MAINTENANCE FORM<br>PT BARAMULTI SUKSESSARANA</h2></br>
        <p>Tanggal {{ $data->tanggal }}</p>
        <div class="section-title">Personal Computer/Laptop</div>
        <table>
            <tbody>
                <tr>
                    <td><strong>User</strong></td>
                    <td>{{ $data->user }}</td>
                    <td><strong>Departemen</strong></td>
                    <td>{{ $data->departemen }}</td>
                    <td><strong></strong></td>
                    <td><strong></strong></td>                
                </tr>
                <tr>
                    <td><strong>Computer Name</strong></td>
                    <td>{{ $data->computer_name }}</td>
                    <td><strong>IP Address</strong></td>
                    <td>{{ $data->ip_address }}</td>
                    <td><strong></strong></td>
                    <td><strong></strong></td>
                </tr>
                <tr>
                    <td><strong>Start Time</strong></td>
                    <td>{{ $data->start_time }}</td>
                    <td><strong>End Time</strong></td>
                    <td>{{ $data->end_time }}</td>
                    <td><strong></strong></td>
                    <td><strong></strong></td>
                </tr>
                <tr>
                    <td><strong>Computer Merk / Model</strong></td>
                    <td>{{ $data->merk }} / {{ $data->model }}</td>
                    <td><strong>S/N</strong></td>
                    <td>{{ $data->sn }}</td>
                    <td><strong>Status</strong></td>
                    <td>({{ $data->sn_status }})</td>
                </tr>
                <tr>
                    <td><strong>Processor / Ghz</strong></td>
                    <td>{{ $data->processor }} / {{ $data->processor_ghz }} GHz</td>
                    <td><strong>Status</strong></td>
                    <td>({{ $data->processor_status }}) </td>
                    <td><strong></strong></td>
                    <td><strong></strong></td>
                </tr>
                <tr>
                    <td><strong>Memory</strong></td>
                    <td>{{ $data->memory_size }} GB </td>
                    <td><strong>Status</strong></td>
                    <td>({{ $data->memory_status }})</td>
                    <td><strong></strong></td>
                    <td><strong></strong></td>
                </tr>
                <tr>
                    <td><strong>Harddisk</strong></td>
                    <td>{{ $data->harddisk_size }} GB</td>
                    <td><strong>Status</strong></td>
                    <td>({{ $data->harddisk_status}})</td>
                    <td><strong></strong></td>
                    <td><strong></strong></td>
              
                </tr>
                <tr>
                    <td><strong>Monitor Merk / Model</strong></td>
                    <td>{{ $data->monitor_merk }} / {{ $data->monitor_model }}</td>
                    <td><strong>S/N</strong></td>
                    <td>{{ $data->monitor_sn}}</td>
                    <td><strong>Status</strong></td>
                    <td>({{ $data->monitor_status}})</td>
                </tr>
                <tr>
                    <td><strong>Mouse</strong></td>
                    <td>{{ $data->mouse_merk }}</td>
                    <td><strong>S/N</strong></td>
                    <td>{{ $data->mouse_sn }}</td>
                    <td><strong>Status</strong></td>
                    <td>({{ $data->mouse_status}})</td>
                </tr>
                <tr>
                    <td><strong>Keyboard</strong></td>
                    <td>{{ $data->keyboard_merk }}</td>
                    <td><strong>S/N</strong></td>
                    <td>{{ $data->keyboard_sn }}</td>
                    <td><strong>Status</strong></td>
                    <td>({{ $data->keyboard_status }})</td>
                </tr>
                <tr>
                    <td><strong>Product Key</strong></td>
                    <td>{{ $data->product_key }}</td>
                    <td><strong>COA Label</strong></td>
                    <td>{{ $data->coa_label }}</td>
                    <td><strong></strong></td>
                    <td><strong></strong></td>
                </tr>
            </tbody>
        </table>
        
        <div class="section-title">Network & Security</div>
        <table>
            <tbody>
                <tr>
                    <td><strong>Internet Access</strong></td>
                    <td class="checkbox-container"><input type="checkbox" {{ $data->internet_access == 'yes' ? 'checked' : '' }}></td>
                    <td><strong>Boot from HDD Only</strong></td>
                    <td class="checkbox-container"><input type="checkbox" {{ $data->boot == 'yes' ? 'checked' : '' }}> </td>
                </tr>
                <tr>
                    <td><strong>Disable Boot Menu</strong></td>
                    <td class="checkbox-container"><input type="checkbox" {{ $data->bootdisable == 'yes' ? 'checked' : '' }}> </td>
                    <td><strong>Disk Clean Up</strong></td>
                    <td class="checkbox-container"><input type="checkbox" {{ $data->diskclean == 'yes' ? 'checked' : '' }}> </td>
                </tr>
                <tr>
                    <td><strong>Antivirus Check</strong></td>
                    <td class="checkbox-container"><input type="checkbox" {{ $data->antivirus == 'yes' ? 'checked' : '' }}> </td>
                    <td><strong>Drive Space Check</strong></td>
                    <td class="checkbox-container"><input type="checkbox" {{ $data->drive == 'yes' ? 'checked' : '' }}> </td>
                </tr>
                <tr>
                    <td><strong>Sticker Update</strong></td>
                    <td class="checkbox-container"><input type="checkbox" {{ $data->sticker == 'yes' ? 'checked' : '' }}> </td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <div class="section-title">Remarks</div>
        <div class="remarks">{{ $data->keterangan }}</div>
        <p></p>
        <p style="display: inline-block; margin-left: 460px;">User</p> 
        <p style="display: inline-block; margin-left: 140px;">IT</p>
        <p></p>
        <p style="display: inline-block; margin-left: 425px;">_______________</p> 
        <p style="display: inline-block; margin-left: 62px;">_______________</p>


    </div>
</body>
</html>
