<!doctype html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>Blog di Jimmy</title>


            @vite(['resources/css/app.css', 'resources/js/app.js'])
        </head>
<body>

        <x-navbar></x-navbar>
        <!-- Inserisci il contenuto di una pagina in maniera dinamica -->
        {{$slot}} 
        
        
        
        <script src="https://kit.fontawesome.com/e4cb2a72fc.js" crossorigin="anonymous"></script>
</body>
</html>