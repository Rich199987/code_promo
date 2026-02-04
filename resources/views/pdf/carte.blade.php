<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carte de Fidélité</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        .card {
            border: 1px solid #000;
            padding: 20px;
            margin: 20px auto;
            width: 80%;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Carte de Fidélité Code_Promo</h1>
        <p><strong>Numéro de carte :</strong> {{ $carte->card_number }}</p>
        <p><strong>Nom :</strong> {{ $carte->first_name }} {{ $carte->last_name }}</p>
        <p><strong>Date d'expiration :</strong> {{ $carte->expiry_date->format('d/m/Y') }}</p>
        <p><strong>Statut :</strong> {{ $carte->is_active ? 'Active' : 'Inactive' }}</p>
    </div>
</body>
</html>