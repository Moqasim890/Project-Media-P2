@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergenen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #87CEEB 0%, #B0E0E6 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin-top: 30px;
            margin-bottom: 30px;
        }
        .header-section {
            background: linear-gradient(135deg, #4682B4 0%, #5F9EA0 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 30px;
            text-align: center;
        }
        .content-section {
            padding: 40px;
        }
        .btn-custom-primary {
            background: linear-gradient(135deg, #4682B4 0%, #5F9EA0 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(70, 130, 180, 0.3);
        }
        .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(70, 130, 180, 0.4);
            color: white;
        }
        .custom-table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .custom-table thead {
            background: linear-gradient(135deg, #4682B4 0%, #5F9EA0 100%);
            color: white;
        }
        .custom-table thead th {
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 20px;
        }
        .custom-table tbody tr {
            transition: all 0.3s ease;
        }
        .custom-table tbody tr:hover {
            background-color: rgba(135, 206, 235, 0.1);
            transform: scale(1.01);
        }
        .custom-table tbody td {
            padding: 20px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(135, 206, 235, 0.2);
        }
        .btn-action {
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-edit {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            border: none;
            color: white;
        }
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 165, 0, 0.4);
            color: white;
        }
        .btn-delete {
            background: linear-gradient(135deg, #DC143C 0%, #B22222 100%);
            border: none;
            color: white;
        }
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
            color: white;
        }
        .alert-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-container">
            <div class="header-section">
                <h1 class="mb-0">
                    <i class="fas fa-leaf me-3"></i>{{ $title }}
                </h1>
                <p class="mb-0 mt-2 opacity-75">Hernan Martino Molina</p>
            </div>
            
            <div class="content-section">
                @if (session('success'))
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Sluiten"></button>
                    </div>
                    <meta http-equiv="refresh" content="3;url={{ route('allergeen.index') }}">
                @elseif (session('error'))
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Sluiten"></button>
                    </div>
                    <meta http-equiv="refresh" content="3;url={{ route('allergeen.index') }}">
                @endif

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="{{ route('allergeen.create') }}" class="btn btn-custom-primary">
                        <i class="fas fa-plus me-2"></i>Nieuw Allergeen
                    </a>
                    <span class="badge bg-info fs-6">{{ count($allergenen) }} allergenen gevonden</span>
                </div>
            
                <div class="table-responsive">
                    <table class="table custom-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-tag me-2"></i>Naam</th>
                                <th><i class="fas fa-info-circle me-2"></i>Omschrijving</th>
                                <th class="text-center"><i class="fas fa-edit me-2"></i>Bewerk</th>
                                <th class="text-center"><i class="fas fa-trash me-2"></i>Verwijder</th>
                            </tr>
                        </thead>
                        <tbody>            
                            @forelse ($allergenen as $allergeen) 
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $allergeen->Naam }}</strong>
                                    </td>
                                    <td class="text-muted">{{ $allergeen->Omschrijving }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('allergeen.edit', $allergeen->Id) }}" class="btn btn-edit btn-action">
                                            <i class="fas fa-edit me-1"></i>Bewerken
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('allergeen.destroy', $allergeen->Id) }}" method="POST" 
                                            onsubmit="return confirm('Weet je zeker dat je dit allergeen wilt verwijderen?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete btn-action">
                                                <i class="fas fa-trash me-1"></i>Verwijderen
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                            <h5>Geen allergenen beschikbaar</h5>
                                            <p>Begin met het toevoegen van een nieuw allergeen</p>
                                        </div>
                                    </td>
                                </tr>  
                            @endforelse          
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
