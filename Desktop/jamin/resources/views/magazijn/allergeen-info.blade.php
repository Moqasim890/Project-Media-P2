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
            background: rgba(237, 137, 54, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-left: 5px solid #ed8936;
        }
        
        .allergen-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid #ed8936;
            transition: all 0.3s ease;
        }
        
        .allergen-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .allergen-name {
            color: #c53030;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .allergen-description {
            color: #4a5568;
            margin: 0;
            line-height: 1.6;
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
            padding: 2rem;
            margin-bottom: 2rem;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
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
        
        .allergen-count {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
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
        
        .warning-icon {
            color: #ed8936;
            font-size: 1.5rem;
        }
        
        .success-icon {
            color: #10b981;
            font-size: 4rem;
            margin-bottom: 1rem;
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
                <i class="fas fa-exclamation-triangle" style="color: #ed8936;"></i>
                {{ $title }}
            </h1>
            <p style="color: #718096; font-size: 1.1rem; margin: 0;">
                Allergeneninformatie voor product: <strong>{{ $product->Naam }}</strong>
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
                        @if($hasAllergenen)
                            <p><strong>Aantal allergenen:</strong> <span class="allergen-count">{{ $allergenen->count() }}</span></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Allergen Information -->
        <div class="content-card">
            @if($hasAllergenen)
                <h3 style="color: #2d3748; margin-bottom: 2rem;">
                    <i class="fas fa-exclamation-triangle warning-icon"></i>
                    Allergeneninformatie
                    <span class="allergen-count">{{ $allergenen->count() }} allergenen gevonden</span>
                </h3>
                
                <div class="row">
                    @foreach($allergenen as $allergeen)
                        <div class="col-md-6">
                            <div class="allergen-card">
                                <div class="allergen-name">
                                    <i class="fas fa-exclamation-circle warning-icon"></i>
                                    {{ $allergeen->Naam }}
                                </div>
                                <p class="allergen-description">
                                    {{ $allergeen->Omschrijving ?? 'Geen beschrijving beschikbaar voor dit allergeen.' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="alert alert-custom alert-info mt-4">
                    <h4><i class="fas fa-info-circle icon"></i>Belangrijke Informatie</h4>
                    <p>Dit product bevat <strong>{{ $allergenen->count() }} allergenen</strong>. Controleer altijd de ingrediëntenlijst en raadpleeg een arts bij twijfel over allergische reacties.</p>
                </div>
            @else
                <!-- Scenario 2: No allergens found -->
                <div class="alert alert-custom alert-success">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h3 style="color: #065f46; margin-bottom: 1rem;">Geen allergenen aanwezig</h3>
                    <p style="font-size: 1.1rem; margin-bottom: 0;">
                        <strong>{{ $product->Naam }}</strong> bevat geen bekende allergenen volgens onze database.
                    </p>
                    <p style="font-size: 0.95rem; margin-top: 0.75rem; color: #065f46; font-weight: 600;">geen bekende allergenen</p>
                    <small style="color: #047857; display: block; margin-top: 1rem;">
                        <i class="fas fa-info-circle icon"></i>
                        Controleer altijd de verpakking voor de meest actuele allergeninformatie.
                    </small>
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