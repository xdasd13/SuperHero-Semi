<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 11px; 
            margin: 0;
            padding: 0;
        }
        h1, p { 
            margin: 0;
            padding: 0;
        }
        .header { 
            text-align: center; 
            margin-bottom: 25px; 
            border-bottom: 2px solid #2c3e50; 
            padding-bottom: 15px;
            width: 100%;
        }
        .title { 
            font-size: 18px; 
            font-weight: bold; 
            color: #2c3e50; 
            margin-bottom: 5px;
            text-align: center;
            width: 100%;
        }
        .subtitle { 
            font-size: 11px; 
            color: #7f8c8d;
            text-align: center;
            width: 100%;
        }
        .table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
            border: 1px solid #34495e;
        }
        .table th { 
            background: #34495e; 
            color: white; 
            padding: 12px 6px; 
            text-align: center; 
            font-size: 9px;
            font-weight: bold;
            border: 1px solid #2c3e50;
            vertical-align: middle;
        }
        .table td { 
            padding: 8px 4px; 
            border: 1px solid #bdc3c7; 
            font-size: 8px; 
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .table tr:nth-child(even) { 
            background: #f8f9fa; 
        }
        .table tr:nth-child(odd) { 
            background: white; 
        }
        .table .col-name {
            width: 25%;
            text-align: left;
            font-weight: bold;
        }
        .table .col-gender {
            width: 12%;
        }
        .table .col-publisher {
            width: 20%;
            font-size: 7px;
        }
        .table .col-alignment {
            width: 15%;
        }
        .table .col-height {
            width: 14%;
        }
        .table .col-weight {
            width: 14%;
        }
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            font-size: 9px; 
            color: #95a5a6; 
            border-top: 1px solid #bdc3c7; 
            padding-top: 15px; 
        }
        .info-summary {
            background: #ecf0f1;
            padding: 12px;
            margin: 15px 0;
            border-radius: 4px;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title"><?= htmlspecialchars($titulo) ?></h1>
        <p class="subtitle">Generado el <?= $fechaGeneracion ?></p>
    </div>

    <div class="info-summary">
        <strong>Total de superhéroes:</strong> <?= $totalSuperheroes ?> | 
        <strong>Géneros:</strong> <?= $generosTexto ?>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th class="col-name">NOMBRE</th>
                <th class="col-gender">GÉNERO</th>
                <th class="col-publisher">PUBLISHER</th>
                <th class="col-alignment">ALINEACIÓN</th>
                <th class="col-height">ALTURA</th>
                <th class="col-weight">PESO</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($superheroes as $hero): ?>
            <tr>
                <td class="col-name"><?= htmlspecialchars($hero['superhero_name'] ?? 'N/A') ?></td>
                <td class="col-gender"><?= htmlspecialchars($hero['gender'] ?? 'N/A') ?></td>
                <td class="col-publisher"><?= htmlspecialchars($hero['publisher_name'] ?? 'N/A') ?></td>
                <td class="col-alignment"><?= htmlspecialchars($hero['alignment'] ?? 'N/A') ?></td>
                <td class="col-height"><?= $hero['height_cm'] ? $hero['height_cm'] . ' cm' : 'N/A' ?></td>
                <td class="col-weight"><?= $hero['weight_kg'] ? $hero['weight_kg'] . ' kg' : 'N/A' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        SuperHero-Semi | <?= $fechaGeneracion ?>
    </div>
</body>
</html>
