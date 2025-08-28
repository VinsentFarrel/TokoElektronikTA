@extends('layout.conquer2')

@section('content')
<div class="container mt-4">
    <form action="{{ route('delivery.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Tanggal</label>
            <input type="datetime-local" name="delivery_date" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jenis Nota</label>
            <select name="delivery_type" class="form-control" required>
                <option value="">-- Pilih Jenis Nota --</option>
                <option value="purchase">Purchase</option>
                <option value="sale">Sale</option>
            </select>
        </div>
        <div class="form-group">
            <label>Nota</label>
            <select id="nota_id" name="nota_id" class="form-control" required>
                <option value="">-- Pilih Nota --</option>
            </select>
        </div>
        <div class="form-group">
            <label>Kurir</label>
            <input type="text" name="courier_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Tracking Number</label>
            <input type="text" name="tracking_number" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="delivery_status" class="form-control" required>
                <option value="pending">Pending</option>
                <option value="in_transit">In Transit</option>
                <option value="delivered">Delivered</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('delivery.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
<script>
    const purchaseNotes = @json($purchases);
    const salesNotes = @json($sales);

    document.querySelector('[name="delivery_type"]').addEventListener('change', function () {
        const notaSelect = document.getElementById('nota_id');
        notaSelect.innerHTML = '<option value="">-- Pilih Nota --</option>';
        const type = this.value;
        const data = type === 'purchase' ? purchaseNotes : salesNotes;

        data.forEach(note => {
            const opt = document.createElement('option');
            opt.value = note.id;
            opt.textContent = `Nota #${note.id}`;
            notaSelect.appendChild(opt);
        });
    });
</script>
@endsection
