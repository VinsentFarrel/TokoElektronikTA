<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buat Nota Jual</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .remove-btn { margin-top: 32px; }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2>Buat Nota Jual</h2>
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <form action="{{ route('salesinvoice.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Jenis Pembayaran</label>
            <select name="payment_type" class="form-control" required>
                <option value="cash">Cash</option>
                <option value="transfer">Transfer</option>
            </select>
        </div>

        <div id="item-container">
            <div class="form-row item-group mb-3">
                <div class="col-md-5">
                    <label>Produk</label>
                    <select name="items[0][product_id]" class="form-control product-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label>Serial Number</label>
                    <select name="items[0][serial_number_id]" class="form-control serial-select" required>
                        <option value="">-- Pilih Serial --</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-btn d-none">Hapus</button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-secondary mb-3" id="add-item-btn">+ Tambah Produk</button>
        <br>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let itemIndex = 1;

function loadSerialOptions(productSelect, serialSelect) {
    const productId = $(productSelect).val();
    $(serialSelect).empty().append('<option value="">Memuat serial...</option>');

    if (productId) {
        $.getJSON(`/get-serial-by-product/${productId}`, function (data) {
            $(serialSelect).empty().append('<option value="">-- Pilih Serial --</option>');
            if (data.length === 0) {
                $(serialSelect).append('<option disabled>Tidak ada serial tersedia</option>');
            } else {
                data.forEach(serial => {
                    $(serialSelect).append(`<option value="${serial.id}">${serial.serial_code}</option>`);
                });
            }
        });
    }
}

$(document).on('change', '.product-select', function () {
    const container = $(this).closest('.item-group');
    const serialSelect = container.find('.serial-select');
    loadSerialOptions(this, serialSelect);
});

$('#add-item-btn').on('click', function () {
    const newItem = $('.item-group:first').clone();
    newItem.find('select').each(function () {
        const name = $(this).attr('name');
        const updatedName = name.replace(/\[\d+\]/, `[${itemIndex}]`);
        $(this).attr('name', updatedName).val('');
    });
    newItem.find('.remove-btn').removeClass('d-none');
    $('#item-container').append(newItem);
    itemIndex++;
});

$(document).on('click', '.remove-btn', function () {
    $(this).closest('.item-group').remove();
});
</script>
</body>
</html>
