<x-landing-layout>
    <section id="beranda" class="bg-hero-img w-full py-60 bg-cover bg-center flex justify-center flex-col items-center">
        <h1 class="text-white text-7xl font-bold">Selamat Datang di</h1>
        <h1 class="text-white text-4xl font-bold">Madrasah Ibtidaiyah Rupe</h1>
    </section>

    <section id="pengumuman" class="flex flex-col gap-4 px-12 py-12">
        <div class="flex justify-between items-end border-b-2 pb-4">
            <h1 class="text-2xl font-bold">Pengumuman Terbaru</h1>
            <a href="{{route('pengumuman.all')}}" class="text-lg font-bold hover:underline hover:text-blue-500">Lihat Semua ></a>
        </div>

        <div class="flex gap-2 justify-left items-start w-full">
            @foreach($pengumuman as $p)
            <div class="w-1/3 bg-white rounded-md shadow-md overflow-hidden border relative">
                <div class="md:flex">
                    <div class="p-8">
                        <div class="uppercase tracking-wide text-xl text-blue-500 font-semibold">{{$p->judul}}</div>
                        <p class="block mt-1 text-md leading-tight font-medium text-black hover:underline">
                            {{formatIndonesianDate($p->tanggal)}}
                        </p>
                        <p class="mt-2 text-slate-500">
                            {{$p->deskripsi}}
                        </p>
                    </div>
                </div>

                <small class="absolute bottom-4 right-4 text-neutral-500">{{formatIndonesianDate($p->created_at)}}, {{$p->user->name}}</small>
            </div>
            @endforeach
        </div>
    </section>

    <section id="agenda" class="flex flex-col gap-4 px-12 py-12">
        <div class="flex justify-between items-end border-b-2 pb-4">
            <h1 class="text-2xl font-bold">Agenda Terbaru</h1>
            <a href="{{route('agenda.all')}}" class="text-lg font-bold hover:underline hover:text-blue-500">Lihat Semua ></a>
        </div>

        <div class="flex gap-2 justify-left items-start w-full">
            @foreach($agenda as $p)
            <div class="w-1/3 bg-white rounded-md shadow-md overflow-hidden border relative">
                <div class="md:flex">
                    <div class="p-8">
                        <div class="uppercase tracking-wide text-xl text-blue-500 font-semibold">{{$p->judul}}</div>

                        <p class="my-4 text-slate-500">
                            {{$p->deskripsi}}
                        </p>
                        <p class="block mt-1 text-md leading-tight font-medium text-black hover:underline">
                            Waktu : {{formatIndonesianDate($p->tanggal)}}, {{$p->waktu}}
                        </p>
                        <p class="block mt-1 text-md leading-tight font-medium text-black hover:underline">
                            Tempat : {{$p->tempat}}
                        </p>
                    </div>
                </div>

                <small class="absolute bottom-4 right-4 text-neutral-500">{{formatIndonesianDate($p->created_at)}}, {{$p->user->name}}</small>
            </div>
            @endforeach
        </div>
    </section>


    <section id="galeri" class="flex flex-col gap-4 px-12 py-12">
        <div class="flex justify-between items-end border-b-2 pb-4">
            <h1 class="text-2xl font-bold">Galeri Sekolah</h1>
            <a href="{{route('galeri.all')}}" class="text-lg font-bold hover:underline hover:text-blue-500">Lihat Semua ></a>
        </div>

        <div class="flex gap-2 justify-left items-start w-full">
            @foreach($galeri as $p)
                <button onclick="showModal('img-{{$p->id}}')" class="relative isolate flex flex-col justify-end items-start overflow-hidden rounded-md px-8 pb-8 pt-40 w-1/3 border shadow-sm">
                    <img src="{{asset('/images/galeri/'.$p->gambar)}}" alt="Galeri" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40"></div>
                    <h3 class="z-10 mt-3 text-3xl font-bold text-white">{{$p->judul}}</h3>
                    <div class="z-10 gap-y-1 overflow-hidden text-sm leading-6 text-gray-300">{{formatIndonesianDate($p->tanggal)}}</div>
                </button>

            <x-bladewind::modal size="big" name='img-{{$p->id}}' cancel_button_label="">
                <img class="w-96 mx-auto" src="{{asset('/images/galeri/'.$p->gambar)}}" />
            </x-bladewind::modal>
            @endforeach
        </div>
    </section>
</x-landing-layout>