<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&display=swap"
        rel="stylesheet">
 @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-black text-white font-hanken-grotesk pb-20">
  
  <div class="px-10">
    <nav class="flex items-center justify-between py-4 border-b border-white/10">
      <div>
        <a href="">
        <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Logo">
        </a>
      </div>
          
      <div class=" space-x-4 font-bold ">
          <a href="#" >Jobs</a>
          <a href="#" >Career</a>
          <a href="#" >Slaraies</a>
          <a href="#" >Companies</a>
      </div>
      @auth
        <div class=" space-x-4 font-bold flex ">
          <a href="/jobs/create" >post a job</a>

          <form action="/logout" method="post">
            @csrf
            @method('DELETE')
            <button>logout</button>
          </form>

        </div>
      @endauth
      
      @guest
          <div class=" space-x-4 font-bold ">
            <a href="/register" >Sign up</a>
            <a href="/login" >Log in</a>
            
          </div>
      @endguest
    </nav>

      <main class="mt-10 max-w-[986px] mx-auto">
        {{ $slot }}
      </main>

  </div>


</body>
</html>