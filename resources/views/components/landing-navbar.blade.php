<header id="navbar" class="bg-white transition sticky z-50 top-0 duration-500 ease-in-out top-0 w-full shadow-md flex items-center justify-between px-12 py-4 shadow-md">
    <!-- logo -->
    <h1 class="w-4/12">
        <a class="font-bold inline-flex gap-3 items-center" href="{{route('landing.home')}}">
            <img class="h-16 rounded-full" src="{{asset('/images/logo.jpg')}}"/>
            <div class="flex flex-col">
                <p class="font-bold">Madrasah Ibtidaiyah Rupe</p>
                <p class="text-sm font-thin">Jl. Lintas Tente-Karumbu Kab. Bima-NTB (84171)</p>
            </div>
        </a>
    </h1>

    <!-- navigation -->
    <nav class="nav font-semibold text-md">
        <ul class="flex items-center">
            <li class="p-4 border-b-2 border-white border-opacity-0 hover:border-opacity-100 hover:text-blue-500 duration-200 cursor-pointer active">
              <a href="/#beranda">Beranda</a>
            </li>
            <li class="p-4 border-b-2 border-white border-opacity-0 hover:border-opacity-100 hover:text-blue-500 duration-200 cursor-pointer active">
              <a href="/#agenda">Agenda</a>
            </li>
            <li class="p-4 border-b-2 border-white border-opacity-0 hover:border-opacity-100 hover:text-blue-500 duration-200 cursor-pointer active">
              <a href="/#pengumuman">Pengumuman</a>
            </li>
            <li class="p-4 border-b-2 border-white border-opacity-0 hover:border-opacity-100 hover:text-blue-500 duration-200 cursor-pointer active">
              <a href="/#galeri">Galeri</a>
            </li>
            <li class="p-4 border-b-2 border-white border-opacity-0 hover:border-opacity-100 hover:text-blue-500 duration-200 cursor-pointer active">
              <a href="{{route('guru.all')}}">Guru</a>
            </li>
            <li class="p-4 border-b-2 border-white border-opacity-0 hover:border-opacity-100 hover:text-blue-500 duration-200 cursor-pointer active">
              <a href="{{route('landing.about')}}">Tentang Kami</a>
            </li>
            <li class="p-4 border-b-2 border-white border-opacity-0 hover:border-opacity-100 hover:text-blue-500 duration-200 cursor-pointer active">
                <a href="{{route('login')}}">Masuk</a>
            </li>
        </ul>
    </nav>
</header>

