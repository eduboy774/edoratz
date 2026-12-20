{{-- For when the site itself is down: no database, settings or built files. The language is not known, so both are shown. --}}
@props(['en', 'sw'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Edora Group</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #0B1224; color: #CBD5E1; font: 18px/1.6 Poppins, system-ui, sans-serif; }
        main { max-width: 34rem; padding: 2rem 1rem; }
        h1 { margin: 0 0 1.5rem; color: #fff; font-size: 2rem; }
    </style>
</head>
<body>
    <main>
        <h1>Edora Group</h1>
        <p>{{ $en }}</p>
        <p lang="sw">{{ $sw }}</p>
    </main>
</body>
</html>
