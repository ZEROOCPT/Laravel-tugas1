<div>
   <html class="h-full bg-gray-100">
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Document</title>
     <!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>


</head>
<body class="h-full"
   
<div class="min-h-full">
  <x-navbar /> 
  
  <x-header> {{ $judul }}</x-header>
  
  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      {{   $slot  }}
    </div>
  </main>
</div>

</body>
</html>
</div>