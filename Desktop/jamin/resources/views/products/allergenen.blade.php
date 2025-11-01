<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Allergenen beheren - {{ $product->Naam }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Allergenen beheren voor: {{ $product->Naam }}</h1>
        <form action="{{ route('products.allergenen.update', $product->Id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <p>Selecteer de allergenen die van toepassing zijn:</p>
                <div class="row">
                    @foreach($allergenen as $a)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="allergenen[]" value="{{ $a->Id }}" id="aller_{{ $a->Id }}" {{ in_array($a->Id, $linkedIds) ? 'checked' : '' }}>
                                <label class="form-check-label" for="aller_{{ $a->Id }}">{{ $a->Naam }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <button class="btn btn-primary">Opslaan</button>
            <a href="{{ route('magazijn.allergeen-info', $product->Id) }}" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>
</body>
</html>
