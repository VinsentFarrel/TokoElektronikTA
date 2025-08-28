@extends('layout.conquer2')

@section('content')
<div class="container">
    <h4>Forecast Moving Average</h4>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('forecast.calculate.process') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Pilih Produk</label>
            <select class="form-control" name="products_id" required>
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Bulan yang akan di-forecast</label>
            <input type="month" class="form-control" name="month"
                value="{{ old('month', session('month')) }}" required>
        </div>

        <button class="btn btn-primary mt-2" name="action" value="calculate">Hitung Forecast</button>

        @if(session('forecast_value'))
            <button class="btn btn-success mt-2 ms-2" name="action" value="save"
                onclick="return confirm('Simpan hasil forecast ini ke database?')">
                Simpan Forecast
            </button>

            <input type="hidden" name="products_id" value="{{ session('products_id') }}">
            <input type="hidden" name="month" value="{{ session('month') }}">
        @endif
    </form>

    <a href="{{ route('forecast.index') }}" class="btn btn-secondary mt-3">← Back to Forecast History</a>

    @if(session('reference_data'))
        <div class="card mt-4">
            <div class="card-header">
                <strong>Rincian Perhitungan Forecast</strong>
            </div>
            <div class="card-body">
                <p><strong>Produk:</strong> {{ session('selected_product') }}</p>
                <p><strong>Bulan Forecast:</strong> {{ session('forecast_month') }}</p>

                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Quantity Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(session('reference_data') as $ref)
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
                        @foreach(session('reference_data') as $ref)
                            <li>
                                Bulan {{ \Carbon\Carbon::parse($ref->month)->format('F Y') }}: {{ $ref->quantity }} unit
                            </li>
                        @endforeach
                    </ul>
                    <p><strong>Rumus:</strong> ({{ session('reference_data')->pluck('quantity')->implode(' + ') }}) / 3 = 
                        <strong>{{ session('forecast_value') }} unit</strong>
                    </p>
                </div>

                <div class="mt-4">
                    <h6 class="text-muted">Visualisasi Penjualan 3 Bulan Terakhir</h6>
                    <canvas id="forecastChart" height="120"></canvas>
                </div>

                <h5 class="mt-4">Hasil Forecast: 
                    <span class="badge bg-success">{{ session('forecast_value') }} unit</span>
                </h5>
                <h5 class="mt-4">Perkiraan Kebutuhan Restock</h5>
                <ul>
                    <li><strong>Stock Saat Ini:</strong> {{ session('current_stock') }}</li>
                    <li><strong>Incoming Stock:</strong> {{ session('incoming_stock') }}</li>
                    <li><strong>Forecast:</strong> {{ session('forecast_value') }}</li>
                    <li><strong>Butuh Restock:</strong> 
                        <span class="btn btn-sm btn-warning" readonly>{{ session('restock_needed') }} unit</span>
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
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@if(session('reference_data'))
<script>
    const ctx = document.getElementById('forecastChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                @foreach(session('reference_data') as $ref)
                    '{{ \Carbon\Carbon::parse($ref->month)->format('F Y') }}',
                @endforeach
            ],
            datasets: [{
                label: 'Quantity Penjualan',
                data: [
                    @foreach(session('reference_data') as $ref)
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
