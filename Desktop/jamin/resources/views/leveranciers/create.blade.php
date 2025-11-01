<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nieuwe leverancier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Nieuwe leverancier</h1>
        <form action="{{ route('leveranciers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Naam</label>
                <input type="text" name="Naam" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contactpersoon</label>
                <input type="text" name="ContactPersoon" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">LeverancierNummer</label>
                <input type="text" name="LeverancierNummer" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mobiel</label>
                <input type="text" name="Mobiel" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Opmerking</label>
                <textarea name="Opmerking" class="form-control"></textarea>
            </div>
            <button class="btn btn-primary">Opslaan</button>
            <a href="{{ route('leveranciers.index') }}" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>
</body>
</html>
