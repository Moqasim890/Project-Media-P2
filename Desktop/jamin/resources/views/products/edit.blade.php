<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product bewerken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Product bewerken</h1>
        <form action="{{ route('products.update', $product->Id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Naam</label>
                <input type="text" name="Naam" class="form-control" value="{{ $product->Naam }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Barcode</label>
                <input type="text" name="Barcode" class="form-control" value="{{ $product->Barcode }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Opmerking</label>
                <textarea name="Opmerking" class="form-control">{{ $product->Opmerking ?? '' }}</textarea>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="IsActief" class="form-check-input" {{ $product->IsActief ? 'checked' : '' }}>
                <label class="form-check-label">Is actief</label>
            </div>
            <button class="btn btn-primary">Opslaan</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>
</body>
</html>
