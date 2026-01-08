<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte de Proyectos</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }

        .header p {
            margin: 5px 0;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .right {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Gobierno de El Salvador</h1>
        <h2>[Nombre de la Institución]</h2>
        <p>Fecha: {{ $fecha }}</p>
    </div>

    <h3>Reporte General de Proyectos</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Proyecto</th>
                <th>Fuente de Fondos</th>
                <th>Monto Planificado</th>
                <th>Monto Patrocinado</th>
                <th>Fondos Propios</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyectos as $proyecto)
                <tr>
                    <td style="text-align: center">{{ $proyecto->id }}</td>
                    <td>{{ $proyecto->NombreProyecto }}</td>
                    <td>{{ $proyecto->fuenteFondos }}</td>
                    <td class="right">$ {{ number_format($proyecto->MontoPlanificado, 2) }}</td>
                    <td class="right">$ {{ number_format($proyecto->MontoPatrocinado, 2) }}</td>
                    <td class="right">$ {{ number_format($proyecto->MontoFondosPropios, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>