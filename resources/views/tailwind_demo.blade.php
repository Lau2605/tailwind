<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <div class="flex h-30 justify-self-center">
        <img src="{{ asset('images\Logo-Rijksoverheid.png') }}" alt="">
    </div>
    <div class="flex h-20 bg-blue-900 text-3xl items-center ">
        <ul class="flex flex-row text-white ml-9">
            <li>Home</li>
            <div class="flex flex-row text-xl space-x-10 > * ml-150">
                <li>Actueel</li>
                <li>Onderwerpen</li>
                <li>Ministeries</li>
                <li>Regering</li>
                <li>Documenten</li>
            </div>
        </ul>
    </div>
    <div>
        <img src="{{ asset('images\Schermafbeelding 2025-09-10 144750.png') }}" alt="">
    </div>
</body>
</html>