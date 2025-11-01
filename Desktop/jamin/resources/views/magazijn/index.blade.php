<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .page-title {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .page-subtitle {
            color: #718096;
            font-size: 1.1rem;
            margin: 0;
        }
        
        .products-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .table {
            margin: 0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .table thead th {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #e2e8f0;
            background: rgba(255, 255, 255, 0.8);
        }
        
        .table tbody tr:hover td {
            background: rgba(66, 153, 225, 0.1);
            transition: all 0.3s ease;
        }
        
        .btn-action {
            border-radius: 10px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            margin: 0.2rem;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-info {
            background: linear-gradient(135deg, #38b2ac 0%, #319795 100%);
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            color: white;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .icon {
            margin-right: 0.5rem;
        }
        
        .badge {
            font-size: 0.85rem;
            padding: 0.5rem 1rem;
            border-radius: 10px;
        }
        
        .badge-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .navigation-links {
            margin-bottom: 2rem;
        }
        
        .nav-link-custom {
            background: rgba(255, 255, 255, 0.9);
            color: #4a5568;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            margin-right: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .nav-link-custom:hover {
            background: rgba(255, 255, 255, 1);
            color: #2d3748;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navigation Links -->
        <div class="navigation-links">
            <a href="{{ route('home') }}" class="nav-link-custom">
                <i class="fas fa-home icon"></i>Home
            </a>
            <a href="{{ route('allergeen.index') }}" class="nav-link-custom">
                <i class="fas fa-exclamation-triangle icon"></i>Allergenen
            </a>
            <a href="{{ route('magazijn.index') }}" class="nav-link-custom" style="background: rgba(66, 153, 225, 0.2);">
                <i class="fas fa-warehouse icon"></i>Magazijn
            </a>
        </div>
        
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-warehouse" style="color: #4299e1;"></i>
                {{ $title }}
            </h1>
            <p class="page-subtitle">Bekijk alle producten in het magazijn, gesorteerd op barcode</p>
        </div>
        
        <!-- Products Table -->
        <div class="products-container">
            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-barcode icon"></i>Barcode</th>
                                <th><i class="fas fa-box icon"></i>Product Naam</th>
                                <th><i class="fas fa-info-circle icon"></i>Beschrijving</th>
                                <th><i class="fas fa-ruler icon"></i>Verpakkingseenheid</th>
                                <th><i class="fas fa-cog icon"></i>Acties</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        <span class="badge badge-primary">{{ $product->Barcode }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $product->Naam }}</strong>
                                    </td>
                                    <td>{{ $product->Omschrijving ?? 'Geen beschrijving' }}</td>
                                    <td>{{ $product->Verpakkingseenheid ?? 'Onbekend' }}</td>
                                    <td>
                                        <a href="{{ route('magazijn.levering-info', $product->Id) }}" 
                                           class="btn btn-info btn-action">
                                            <i class="fas fa-truck icon"></i>Levering Info
                                        </a>
                                        <a href="{{ route('magazijn.allergeen-info', $product->Id) }}" 
                                           class="btn btn-warning btn-action">
                                            <i class="fas fa-exclamation-triangle icon"></i>Allergenen
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open" style="font-size: 4rem; color: #a0aec0; margin-bottom: 1rem;"></i>
                    <h3 style="color: #4a5568;">Geen producten gevonden</h3>
                    <p style="color: #718096;">Er zijn momenteel geen producten in het magazijn.</p>
                </div>
            @endif
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>