<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('mapel.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Ubah Mata Pelajaran</h1>
        </div>

        <form method="POST" action="{{route('mapel.update', $mapel->id)}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nama Mata Pelajaran')" />
                <input name="nama" type="text" value="{{$mapel->nama}}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2">
                <x-bladewind::button can_submit="true" class="py-3 mt-6 text-center rounded-md">
                    Simpan
                </x-bladewind::button>
            </div>
        </form>
    </div>

    
</x-dashboard-layout>