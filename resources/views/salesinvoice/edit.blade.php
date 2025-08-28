<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Nota Jual</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Nota Jual</h2>
    <form action="{{ route('salesinvoice.update', $invoice->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="payment_type">Jenis Pembayaran</label>
            <select name="payment_type" class="form-control">
                <option value="cash" {{ $invoice->payment_type == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="transfer" {{ $invoice->payment_type == 'transfer' ? 'selected' : '' }}>Transfer</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status Pembayaran</label><br>
            <input type="checkbox" name="payment_status" value="1" {{ $invoice->payment_status ? 'checked' : '' }}> Sudah Dibayar
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    </form>
</div>
</body>
</html>