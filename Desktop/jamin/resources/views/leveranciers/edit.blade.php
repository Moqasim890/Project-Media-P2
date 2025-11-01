<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leverancier bewerken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Leverancier bewerken</h1>
        <form action="{{ route('leveranciers.update', $leverancier->Id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Naam</label>
                <input type="text" name="Naam" class="form-control" value="{{ $leverancier->Naam }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contactpersoon</label>
                <input type="text" name="ContactPersoon" class="form-control" value="{{ $leverancier->ContactPersoon }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">LeverancierNummer</label>
                <input type="text" name="LeverancierNummer" class="form-control" value="{{ $leverancier->LeverancierNummer }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mobiel</label>
                <input type="text" name="Mobiel" class="form-control" value="{{ $leverancier->Mobiel }}" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="IsActief" class="form-check-input" {{ $leverancier->IsActief ? 'checked' : '' }}>
                <label class="form-check-label">Is actief</label>
            </div>
            <div class="mb-3">
                <label class="form-label">Opmerking</label>
                <textarea name="Opmerking" class="form-control">{{ $leverancier->Opmerking ?? '' }}</textarea>
            </div>
            <button class="btn btn-primary">Opslaan</button>
            <a href="{{ route('leveranciers.index') }}" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>
</body>
</html>
