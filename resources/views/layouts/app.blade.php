<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Biblioteca')</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        input.invalido, select.invalido { border: 2px solid #c0392b; }
        .error { color: #c0392b; font-size: 14px; }
        .alerta-error { background: #fdecea; border: 1px solid #c0392b; padding: 10px; margin-bottom: 15px; }
        .exito { background: #eafaf1; border: 1px solid #27ae60; padding: 10px; margin-bottom: 15px; }
        button, .boton { margin-top: 15px; padding: 10px 18px; background: #2c3e50; color: #fff;
                         border: 0; text-decoration: none; cursor: pointer; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    @yield('contenido')
</body>
</html>