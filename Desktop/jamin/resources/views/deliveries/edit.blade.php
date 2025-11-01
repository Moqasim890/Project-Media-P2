<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Levering bewerken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Levering bewerken voor: {{ $product->Naam }}</h1>
        <form action="{{ route('deliveries.update', [$product->Id, $delivery->Id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Leverancier</label>
                <select name="LeverancierId" class="form-control" required>
                    @foreach($leveranciers as $l)
                        <option value="{{ $l->Id }}" {{ $l->Id == $delivery->LeverancierId ? 'selected' : '' }}>{{ $l->Naam }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Datum levering</label>
                <input type="date" name="DatumLevering" class="form-control" value="{{ $delivery->DatumLevering }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Aantal</label>
                <input type="number" name="Aantal" class="form-control" value="{{ $delivery->Aantal }}" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Datum eerstvolgende levering</label>
                <input type="date" name="DatumEerstVolgendeLevering" class="form-control" value="{{ $delivery->DatumEerstVolgendeLevering }}">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="IsActief" class="form-check-input" {{ $delivery->IsActief ? 'checked' : '' }}>
                <label class="form-check-label">Is actief</label>
            </div>
            <div class="mb-3">
                <label class="form-label">Opmerking</label>
                <textarea name="Opmerking" class="form-control">{{ $delivery->Opmerking ?? '' }}</textarea>
            </div>
            <button class="btn btn-primary">Opslaan</button>
            <a href="{{ route('magazijn.levering-info', $product->Id) }}" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>
</body>
</html>
