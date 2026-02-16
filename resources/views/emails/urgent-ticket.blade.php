<!DOCTYPE html>
<html>
<head>
    <style>
        .header { background-color: #4B0082; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; border: 1px solid #4B0082; }
        .priority { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Universidad Continental - Soporte TI</h1>
    </div>
    <div class="content">
        <p>Se ha reportado una incidencia de <span class="priority">PRIORIDAD ALTA</span>.</p>
        <p><strong>Título:</strong> {{ $ticket->title }}</p>
        <p><strong>Ubicación:</strong> {{ $ticket->location }}</p>
        <p><strong>Descripción:</strong> {{ $ticket->description }}</p>
        <hr>
        <p>Por favor, ingrese al sistema para asignar un técnico de inmediato.</p>
    </div>
</body>
</html>