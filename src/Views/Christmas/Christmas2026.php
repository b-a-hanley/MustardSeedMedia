<head>
  <title>Merry Christmas <?= htmlspecialchars($name) ?></title>
  <meta name="description" content="Tis The Season"> 
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="/assets/Logo-brown-flav.ico">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
  <link rel="stylesheet" href="/assets/css/Mustard.css">
</head>

<main class="flex-grow bg-[#5E1C25] relative overflow-hidden">

  <div class="box">
    <img src="/assets/holly.svg" alt="">
  </div>

  <div class="bg-section-background min-h-96 shadow-xl justify-center mx-3 my-3 rounded-xl py-9 relative z-10">

    <div class="text-center px-6 py-20 pb-9">
      <span class="mt-2 text-4xl font-bold tracking-tight text-colour sm:text-5xl">Dear</span>
      <span class="mt-2 text-4xl font-bold tracking-tight text-primary sm:text-5xl"><?= htmlspecialchars($name) ?></span>
    </div>
    <!-- Train Trips -->
    <div class="bg-[#6b705c] rounded-xl shadow-lg mx-4 my-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center py-6 px-6">
        <div class="md:col-span-2 mx-auto max-w-2xl text-center text-2xl md:text-left">
          <div class="py-3">
            <p class="mt-2 text-xl font-bold tracking-tight text-white sm:text-3xl">Train Trips</p>
            <p class="mt-6 py-2 text-lg leading-8 text-white">It's been lovely touring round the UK and seeing good friends, catching up and reminiscing. It is the main way I use my ever limited annual leave</p>
            <p class="mt-6 py-2 text-lg leading-8 text-white">It's also been lovely to have some overdue meetups and finally meet face to face.</p>
          </div>
        </div>
        <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Train Trips" src="/assets/Florence.jpeg">
        </div>
        <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Train Trips" src="/assets/Alex.jpeg">
        </div>
        
        <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Train Trips" src="/assets/Sam.jpeg">
        </div>
        <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Train Trips" src="/assets/21.jpeg">
        </div>
      </div>
    </div>

    <!-- Software Softie -->
    <div class="bg-[#6b705c] rounded-xl shadow-lg mx-4 my-6">
      <div class="grid grid-cols-1 gap-8 items-center py-6 px-6 md:grid-cols-2">
        <div class="mx-auto max-w-2xl text-center text-2xl md:text-left">
          <div class="py-3">
            <p class="mt-2 text-xl font-bold tracking-tight text-white sm:text-3xl">Software Softie</p>
            <p class="mt-6 py-2 text-lg leading-8 text-white">I've really enjoyed developing as a programmer. I normally cycle around 70 miles a week commuting to work.</p>
            <p class="mt-6 py-2 text-lg leading-8 text-white">Recently, I've been training new employees and have particularly enjoyed being at the heart of some of our new developments.</p>
          </div>
        </div>
        <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Software Softie" src="/assets/Dashboard.jpeg">
        </div>
      </div>
    </div>

    <!-- Appearing Anglican -->
    <div class="bg-[#6b705c] rounded-xl shadow-lg mx-4 my-6">
      <div class="grid grid-cols-1 gap-8 items-center py-6 px-6 md:grid-cols-2">
        <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Sermon.jpeg">
        </div>
        <div class="mx-auto max-w-2xl text-center text-2xl md:text-left">
          <div class="py-3">
            <p class="mt-2 text-xl font-bold tracking-tight text-white sm:text-3xl">Appearing Anglican (But Baptist)</p>
            <p class="mt-6 py-2 text-lg leading-8 text-white">I feel settled at my family's church, attending a regular men's Bible study which spurs much thought. I've been enriched by friends at church who feel like family.</p>
            <p class="mt-6 py-2 text-lg leading-8 text-white">Over the summer, I attended a preaching course and have now given sermons on Job 9, Philippians 2 and “O Come, O Come, Emmanuel”. Message me if you would like to see the video :)</p>
            <p class="mt-6 py-2 text-lg leading-8 text-white">This has meant overcoming my fear of books, and I've read more this year than I have in the last decade.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Romancing Romania -->
    <div class="bg-[#6b705c] rounded-xl shadow-lg mx-4 my-6">
      
    <div class="grid md:grid-cols-1 gap-8 items-center py-6 px-6 md:grid-cols-2">
      <div class="mx-auto max-w-2xl text-center py-6 px-6">
        <p class="mt-2 text-xl font-bold tracking-tight text-white sm:text-3xl">Romancing Romania</p>
        <p class="mt-6 py-2 text-lg leading-8 text-white">Don't worry, I wasn't desperately attempting to find romance in Romania, but I did find the country to have such beauty.</p>
        <p class="mt-6 py-2 text-lg leading-8 text-white">From the scenic views of its mountainous ranges and its peaceful monasteries to its rich architecture and even richer food.</p>
        <p class="mt-6 py-2 text-lg leading-8 text-white">One thing that had to be more to be desired though was the driving, from texting taxis, smashed cars and hard breaking, It was a experience.</p>
      </div>
      <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Sinaia.jpeg">
        </div>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center py-6 px-6">
  <div class="flex justify-center">
    <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Monastry.jpeg">
  </div>
  <div class="flex justify-center">
    <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Mountains.jpeg">
  </div>
  <div class="flex justify-center">
    <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Deco.jpeg">
  </div>
  <div class="flex justify-center">
    <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Art.jpeg">
  </div>
</div>
    </div>

    <!-- Hermeneutic Hiking -->
    <div class="bg-[#6b705c] rounded-xl shadow-lg mx-4 my-6">
      
    <div class="grid grid-cols-1 gap-8 items-center py-6 px-6 md:grid-cols-2">
      <div class="mx-auto max-w-2xl text-center py-6 px-6">
        <p class="mt-2 text-xl font-bold tracking-tight text-white sm:text-3xl">Hermeneutic Hiking</p>
        <p class="mt-6 py-2 text-lg leading-8 text-white">I was told this title was pretentious, but who doesn't like a big word that you have to look up, all for the sake of maintaining alliteration?</p>
        <p class="mt-6 py-2 text-lg leading-8 text-white">I've recently gathered my most argumentative friends together to argue with one another. So far, we've been to Cheddar and the New Forest, having some deep and sometimes quite silly debates.</p>
        <p class="mt-6 py-2 text-lg leading-8 text-white">This has definitely been one of my highlights of the year.</p>
      </div>
      
      <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/CheddarBaptist.jpeg">
        </div>
      <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Cheddar.jpeg">
        </div>
        <div class="flex justify-center">
          <img class="h-auto max-w-full rounded-lg shadow-lg" alt="Church life" src="/assets/Fire.jpeg">
        </div>
    </div>
    </div>

    <div class="text-center px-6 pb-9">
      <span class="mt-2 text-4xl font-bold tracking-tight text-colour sm:text-5xl">Merry Christmas</span>
      <span class="mt-2 text-4xl font-bold tracking-tight text-colour sm:text-5xl"><?= htmlspecialchars($name) ?></span>
      
      <p class="mt-2 text-4xl font-bold tracking-tight text-colour sm:text-5xl">From Ben</p>
    </div>

  </div>

  <div class="box2">
    <img src="/assets/holly.svg" alt="">
  </div>

</main>

<style>
  .box img {
    position: absolute;
    top: 0;
    right: 0;
    width: 30vw;
    max-width: 200px;
    pointer-events: none;
    z-index: 20;
  }

  .box2 img {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 30vw;
    max-width: 350px;
    pointer-events: none;
    z-index: 20;
  }
</style>
