@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergeen bewerken</title>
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
            margin-top: 50px;
            margin-bottom: 50px;
            max-width: 600px;
        }
        .header-section {
            background: linear-gradient(135deg, #FF8C00 0%, #FFA500 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 30px;
            text-align: center;
        }
        .content-section {
            padding: 40px;
        }
        .form-control {
            border-radius: 15px;
            border: 2px solid rgba(135, 206, 235, 0.3);
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #FF8C00;
            box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
        }
        .form-label {
            font-weight: 600;
            color: #FF8C00;
            margin-bottom: 10px;
        }
        .form-text {
            color: #6c757d;
            font-style: italic;
        }
        .btn-custom-primary {
            background: linear-gradient(135deg, #FF8C00 0%, #FFA500 100%);
            border: none;
            border-radius: 25px;
            padding: 15px 40px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 140, 0, 0.3);
        }
        .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 140, 0, 0.4);
            color: white;
        }
        .btn-secondary {
            border-radius: 25px;
            padding: 15px 40px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
        }
        .error-text {
            color: #DC143C;
            font-size: 14px;
            margin-top: 5px;
        }
        .current-value {
            background: rgba(255, 140, 0, 0.1);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #FF8C00;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="main-container">
            <div class="header-section">
                <h1 class="mb-0">
                    <i class="fas fa-edit me-3"></i>{{ $title }}
                </h1>
                <p class="mb-0 mt-2 opacity-75">Bewerk de details van het allergeen</p>
            </div>
            
            <div class="content-section">
                <div class="current-value">
                    <h6 class="text-muted mb-2">
                        <i class="fas fa-info-circle me-2"></i>Huidige gegevens:
                    </h6>
                    <strong>{{ $allergeen->Naam }}</strong>
                    <p class="mb-0 mt-1 text-muted">{{ $allergeen->Omschrijving }}</p>
                </div>

                <form method="POST" action="{{ route('allergeen.update', $allergeen->Id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="InputName" class="form-label">
                            <i class="fas fa-tag me-2"></i>Naam allergeen
                        </label>
                        <input name="name" type="text" class="form-control" id="InputName" 
                               value="{{ old('name', $allergeen->Naam) }}" placeholder="Bijv. Glutenallergie"
                               aria-describedby="nameHelp">
                        <div id="nameHelp" class="form-text">
                            <i class="fas fa-info-circle me-1"></i>Wijzig hier de naam van de allergeen.
                        </div>
                        @error('name')
                            <div class="error-text">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="InputDescription" class="form-label">
                            <i class="fas fa-info-circle me-2"></i>Omschrijving allergeen
                        </label>
                        <textarea name="description" class="form-control" id="InputDescription" 
                                  rows="4" placeholder="Bijv. Allergie voor gluten, voorkomend in granen zoals tarwe, gerst en rogge"
                                  aria-describedby="descriptionHelp">{{ old('description', $allergeen->Omschrijving) }}</textarea>
                        <div id="descriptionHelp" class="form-text">
                            <i class="fas fa-info-circle me-1"></i>Wijzig hier de omschrijving van de allergeen.
                        </div>
                        @error('description')
                            <div class="error-text">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-3 justify-content-center">
                        <button type="submit" class="btn btn-custom-primary">
                            <i class="fas fa-save me-2"></i>Bijwerken
                        </button>
                        <a href="{{ route('allergeen.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Annuleren
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>