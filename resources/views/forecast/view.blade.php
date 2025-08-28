@extends('layout.conquer2')

@section('content')
<div class="container">
    <h4>Forecast Produk: <strong>{{ $product->name }}</strong></h4>
       

        <div class="card mt-4">
            <div class="card-header">
                <strong>Rincian Perhitungan Forecast Terakhir</strong>
            </div>
            <div class="card-body">
                <p><strong>Produk:</strong> {{ $product->name }}</p>
                <p><strong>Bulan Forecast:</strong> {{ $latestDate->format('F Y') }}</p>

                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Quantity Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referenceData as $ref)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($ref->month)->format('F Y') }}</td>
                                <td>{{ $ref->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    <h6>Proses Perhitungan:</h6>
                    <p>Forecast dihitung berdasarkan rata-rata penjualan 3 bulan terakhir:</p>
                    <ul>
                        @foreach($referenceData as $ref)
                            <li>
                                Bulan {{ \Carbon\Carbon::parse($ref->month)->format('F Y') }}: {{ $ref->quantity }} unit
                            </li>
                        @endforeach
                    </ul>
                    <p><strong>Rumus:</strong> ({{ $referenceData->pluck('quantity')->implode(' + ') }}) / 3 = 
                        <strong>{{ $latestForecast->forecast_value }} unit</strong>
                    </p>
                </div>

                <div class="mt-4">
                    <h6 class="text-muted">Visualisasi Penjualan 3 Bulan Terakhir</h6>
                    <canvas id="forecastChart" height="120"></canvas>
                </div>

                <h5 class="mt-4">Hasil Forecast: 
                    <span class="badge bg-success">{{ $latestForecast->forecast_value }} unit</span>
                </h5>
                <h5 class="mt-4">Perkiraan Kebutuhan Restock</h5>
                <ul>
                    <li><strong>Stock Saat Ini:</strong> {{ $currentStock }}</li>
                    <li><strong>Incoming Stock:</strong> {{ $incomingStock }}</li>
                    <li><strong>Forecast:</strong> {{ $latestForecast->forecast_value }}</li>
                    <li><strong>Butuh Restock:</strong> 
                        <span class="badge bg-danger">{{ $restockNeeded }} unit</span>
                    </li>
                    <li>
                        <strong>Keterangan:</strong>
                        @if(session('restock_needed') > 0)
                            <span class="text-danger fw-bold">Perlu restock segera</span>
                        @else
                            <span class="text-success fw-bold">Tidak perlu restock</span>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@if(!$referenceData->isEmpty())
<script>
    const ctx = document.getElementById('forecastChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                @foreach($referenceData as $ref)
                    '{{ \Carbon\Carbon::parse($ref->month)->format('F Y') }}',
                @endforeach
            ],
            datasets: [{
                label: 'Quantity Penjualan',
                data: [
                    @foreach($referenceData as $ref)
                        {{ $ref->quantity }},
                    @endforeach
                ],
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: 'rgba(54, 162, 235, 1)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
@endif
@endsection
