<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leveranciers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Leveranciers</h1>
        <a href="{{ route('leveranciers.create') }}" class="btn btn-primary mb-3">Nieuwe leverancier</a>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Naam</th>
                    <th>Contactpersoon</th>
                    <th>Mobiel</th>
                    <th>Acties</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leveranciers as $l)
                <tr>
                    <td>{{ $l->Id }}</td>
                    <td>{{ $l->Naam }}</td>
                    <td>{{ $l->ContactPersoon }}</td>
                    <td>{{ $l->Mobiel }}</td>
                    <td>
                        <a href="{{ route('leveranciers.edit', $l->Id) }}" class="btn btn-sm btn-warning">Bewerk</a>
                        <form action="{{ route('leveranciers.destroy', $l->Id) }}" method="POST" style="display:inline-block">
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
