<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <title>Vehicle Audit Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2, h3 {
            margin-bottom: 5px;
        }

        hr {
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
            text-align: left;
        }

        .summary-box {
            line-height: 1.6;
        }

        .expired { color: red; }
        .warning { color: orange; }
        .valid { color: green; }
    </style>
</head>

<body>

<h2>🚗 Vehicle Audit Report</h2>

{{-- VEHICLE INFO --}}
<h3>Vehicle Information</h3>
<p>
    <strong>Name:</strong> {{ $vehicle->name }} <br>
    <strong>Registration:</strong> {{ $vehicle->registration_number }} <br>
    <strong>Type:</strong> {{ $vehicle->type ?? 'N/A' }} <br>
    <strong>Expected Avg:</strong> {{ $vehicle->expected_avg }} KM/L
</p>

<hr>

{{-- DRIVER INFO --}}
<h3>👨‍✈️ Driver Information</h3>
<p>
    <strong>Name:</strong> {{ $driver->name ?? 'N/A' }} <br>
    <strong>Phone:</strong> {{ $driver->phone ?? 'N/A' }} <br>
    <strong>License No:</strong> {{ $driver->license_number ?? 'N/A' }} <br>
    <strong>License Expiry:</strong> {{ $driver->license_expiry_date ?? 'N/A' }} <br>

    <strong>Status:</strong>
    @if($license_status == 'EXPIRED')
        <span class="expired">EXPIRED</span>
    @elseif($license_status == 'EXPIRING SOON')
        <span class="warning">EXPIRING SOON</span>
    @else
        <span class="valid">VALID</span>
    @endif
</p>

<hr>

{{-- SUMMARY --}}
<h3>📊 Summary</h3>
<div class="summary-box">
    Total Fuel: {{ $total_fuel }} L <br>
    Total Fuel Cost: ৳ {{ $total_fuel_cost }} <br>
    Total Distance: {{ $total_distance }} km <br>
    Fuel Efficiency: {{ $fuel_efficiency }} km/L <br>
    Cost Per KM: ৳ {{ $cost_per_km }} <br>
    Avg Fuel Price: ৳ {{ $avg_fuel_price }} <br>
    Last Odometer: {{ $last_odometer }} km
</div>

<hr>

{{-- 📄 VEHICLE DOCUMENTS --}}
<h3>📄 Vehicle Documents</h3>

<table>
    <thead>
        <tr>
            <th>Type</th>
            <th>Document No</th>
            <th>Issue Date</th>
            <th>Expiry Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($documents as $doc)
        <tr>
            <td>{{ strtoupper($doc['type']) }}</td>
            <td>{{ $doc['number'] }}</td>
            <td>{{ $doc['issue_date'] }}</td>
            <td>{{ $doc['expiry_date'] }}</td>
            <td>
                @if($doc['status'] == 'EXPIRED')
                    <span class="expired">EXPIRED</span>
                @elseif($doc['status'] == 'EXPIRING SOON')
                    <span class="warning">EXPIRING SOON</span>
                @else
                    <span class="valid">VALID</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

{{-- ⛽ FUEL LOGS --}}
<h3>⛽ Fuel Logs</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Liters</th>
            <th>Price/L</th>
            <th>Total Cost</th>
            <th>Odometer</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vehicle->fuelLogs as $log)
        <tr>
            <td>{{ $log->date }}</td>
            <td>{{ $log->liters }}</td>
            <td>{{ $log->price_per_liter }}</td>
            <td>{{ $log->total_cost }}</td>
            <td>{{ $log->odometer }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

{{-- 🛣 TRIPS --}}
<h3>🛣 Trips</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Start Odometer</th>
            <th>End Odometer</th>
            <th>Distance (KM)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vehicle->trips as $trip)
        <tr>
            <td>{{ $trip->date }}</td>
            <td>{{ $trip->start_odometer }}</td>
            <td>{{ $trip->end_odometer }}</td>
            <td>{{ $trip->distance }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

{{-- 🔧 MAINTENANCE RECORDS (NEW SECTION) --}}
<h3>🔧 Maintenance Records</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Description</th>
            <th>Cost</th>
            <th>Odometer</th>
            <th>Workshop</th>
            <th>Status</th>
            <th>Next Service</th>
        </tr>
    </thead>

    <tbody>
        @forelse($vehicle->maintenanceRecords as $maintenance)
        <tr>
            <td>{{ $maintenance->service_date }}</td>

            <td>{{ strtoupper($maintenance->maintenance_type) }}</td>

            <td>{{ $maintenance->description ?? 'N/A' }}</td>

            <td>৳ {{ number_format($maintenance->cost, 2) }}</td>

            <td>{{ $maintenance->odometer ?? 'N/A' }}</td>

            <td>
                {{ $maintenance->workshop_name ?? $maintenance->vendor_name ?? 'N/A' }}
            </td>

            <td>
                @if($maintenance->status == 'completed')
                    <span class="valid">COMPLETED</span>
                @elseif($maintenance->status == 'in_progress')
                    <span class="warning">IN PROGRESS</span>
                @elseif($maintenance->status == 'pending')
                    <span class="warning">PENDING</span>
                @else
                    <span class="expired">CANCELLED</span>
                @endif
            </td>

            <td>
                {{ $maintenance->next_service_date ?? 'N/A' }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align:center;">
                No maintenance records found
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<hr>

<p>
    Generated At: {{ now() }}
</p>

</body>
</html>