<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Producten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Producten</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Nieuw product</a>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Naam</th>
                    <th>Barcode</th>
                    <th>Acties</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                <tr>
                    <td>{{ $p->Id }}</td>
                    <td>{{ $p->Naam }}</td>
                    <td>{{ $p->Barcode }}</td>
                    <td>
                        <a href="{{ route('products.edit', $p->Id) }}" class="btn btn-sm btn-warning">Bewerk</a>
                        <form action="{{ route('products.destroy', $p->Id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Verwijder</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
