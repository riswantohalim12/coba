<x-landing-layout>
    <section class="flex flex-col gap-4 py-12 bg-white px-12">
        <h1 class="w-full text-center text-3xl font-bold pb-4 border-b-2">Agenda</h1>

        <div class="flex flex-wrap gap-2 justify-left items-start w-full">
            @foreach($data as $p)
            <div class="w-[32%] bg-white rounded-md shadow-md overflow-hidden border relative">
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
</x-landing-layout>