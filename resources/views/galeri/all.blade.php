<x-landing-layout>
    <section class="flex flex-col gap-4 py-12 bg-white px-12">
        <h1 class="w-full text-center text-3xl font-bold pb-4 border-b-2">Galeri</h1>

        <div class="flex flex-wrap gap-2 justify-left items-start w-full">
            @foreach($data as $p)
                <button onclick="showModal('img-{{$p->id}}')" class="relative isolate flex flex-col justify-end items-start overflow-hidden rounded-md px-8 pb-8 pt-40 w-[32%] border shadow-sm">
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