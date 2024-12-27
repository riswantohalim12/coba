<x-landing-layout>
    <section class="flex flex-col gap-4 py-12 bg-white px-12">
        <h1 class="w-full text-center text-3xl font-bold pb-4 border-b-2">Guru SMKN 1 Langgudu</h1>

        <div class="flex flex-wrap gap-2 justify-left items-start w-full">
            @foreach($data as $p)
            <div class="w-[25%] bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
                <div>
                    <img class="rounded-t-lg h-72 object-cover w-full" src="{{asset('/images/guru/'.$p->foto)}}" alt="" />
                </div>
                <div class="p-5">
                    <p>
                        <h5 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{$p->nama}}</h5>
                    </p>
                    <small class="text-sm mb-6">NIP. {{$p->nip}}</small>
                    <p class="mt-3 font-normal text-gray-700 dark:text-gray-400">
                        TTL : {{$p->tempat_lahir}}, {{formatIndonesianDate($p->tanggal_lahir)}}
                    </p>
                    <p class="font-normal text-gray-700 dark:text-gray-400">
                        Mata Pelajaran : {{$p->mata_pelajaran}}
                    </p>

                </div>
            </div>
            @endforeach
        </div>
    </section>
</x-landing-layout>