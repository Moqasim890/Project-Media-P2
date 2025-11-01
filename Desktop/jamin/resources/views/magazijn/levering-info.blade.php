<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ $product->Naam }}</title>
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
        
        .content-card {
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
        
        .product-info {
            background: rgba(66, 153, 225, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-left: 5px solid #4299e1;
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
        
        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }
        
        .alert-custom {
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%);
            color: #7c2d12;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%);
            color: #1e3a8a;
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
        
        .badge-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
            <a href="{{ route('magazijn.index') }}" class="nav-link-custom">
                <i class="fas fa-warehouse icon"></i>Magazijn
            </a>
        </div>
        
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-truck" style="color: #4299e1;"></i>
                {{ $title }}
            </h1>
            <p style="color: #718096; font-size: 1.1rem; margin: 0;">
                Leveringsinformatie voor product: <strong>{{ $product->Naam }}</strong>
            </p>
        </div>
        
        <!-- Product Information -->
        <div class="content-card">
            <div class="product-info">
                <h3 style="color: #2d3748; margin-bottom: 1rem;">
                    <i class="fas fa-box icon"></i>Product Details
                </h3>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Barcode:</strong> <span class="badge badge-primary">{{ $product->Barcode }}</span></p>
                        <p><strong>Naam:</strong> {{ $product->Naam }}</p>
                        <p><strong>Beschrijving:</strong> {{ $product->Omschrijving ?? 'Geen beschrijving' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Verpakkingseenheid:</strong> {{ $product->Verpakkingseenheid ?? 'Onbekend' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Delivery Information -->
        <div class="content-card">
            @if($hasStock ?? true)
                <h3 style="color: #2d3748; margin-bottom: 2rem;">
                    <i class="fas fa-shipping-fast icon"></i>Leveringsinformatie
                </h3>
                
                @if($leveringen->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-calendar icon"></i>Datum Levering</th>
                                    <th><i class="fas fa-sort-numeric-up icon"></i>Aantal</th>
                                    <th><i class="fas fa-calendar-check icon"></i>Datum Laatst Geleverd</th>
                                    <th><i class="fas fa-truck icon"></i>Leverancier</th>
                                    <th><i class="fas fa-map-marker-alt icon"></i>Contact</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leveringen as $levering)
                                    <tr>
                                        <td>
                                            <span class="badge badge-success">
                                                {{ $levering->DatumLevering ? \Carbon\Carbon::parse($levering->DatumLevering)->format('d-m-Y') : 'Onbekend' }}
                                            </span>
                                        </td>
                                        <td><strong>{{ number_format($levering->Aantal) }}</strong></td>
                                        <td>
                                            {{ $levering->DatumEerstVolgendeLevering ? \Carbon\Carbon::parse($levering->DatumEerstVolgendeLevering)->format('d-m-Y') : 'N.v.t.' }}
                                        </td>
                                        <td>
                                            <strong>{{ $levering->leverancier->Naam }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                {{-- Use ContactPersoon and Mobiel from leverancier table --}}
                                                <small>{{ $levering->leverancier->ContactPersoon ?? $levering->leverancier->Naam }}</small><br>
                                                <small>📞 {{ $levering->leverancier->Mobiel ?? 'Onbekend' }}</small><br>
                                                <small>🔢 {{ $levering->leverancier->LeverancierNummer ?? '' }}</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-custom alert-info">
                        <h4><i class="fas fa-info-circle icon"></i>Geen leveringen gevonden</h4>
                        <p>Er zijn momenteel geen leveringen geregistreerd voor dit product.</p>
                    </div>
                @endif
            @else
                <!-- Scenario 2: Product not in stock -->
                <div class="alert alert-custom alert-warning">
                    <h4><i class="fas fa-exclamation-triangle icon"></i>Product niet op voorraad</h4>
                    <p><strong>{{ $product->Naam }}</strong> is momenteel niet op voorraad in het magazijn.</p>
                    <p><strong>Verwachte levering:</strong> {{ $expectedDelivery ?? '30-04-2023' }}</p>
                    <p>Neem contact op met de leverancier voor meer informatie over de volgende levering.</p>
                </div>
            @endif
        </div>
        
        <!-- Back Button -->
        <div class="text-center">
            <a href="{{ route('magazijn.index') }}" class="btn-back">
                <i class="fas fa-arrow-left icon"></i>Terug naar Magazijn Overzicht
            </a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>