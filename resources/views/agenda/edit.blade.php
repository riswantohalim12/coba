<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('agenda.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Ubah Agenda</h1>
        </div>

        <form method="POST" action="{{route('agenda.update', $agenda->id)}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Judul Agenda')" />
                <input name="judul" type="text" class="border-1 border-gray-300 rounded-md" value="{{$agenda->judul}}" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Deskripsi Agenda')" />
                <textarea name="deskripsi" class="border-1 border-gray-300 rounded-md" required>{{$agenda->deskripsi}}</textarea>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Tanggal Agenda')" />
                <input name="tanggal" type="date" class="border-1 border-gray-300 rounded-md" value="{{$agenda->tanggal}}" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Waktu Agenda')" />
                <input name="waktu" type="text" class="border-1 border-gray-300 rounded-md" value="{{$agenda->waktu}}" required />
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Tempat Pelaksanaan')" />
                <input name="tempat" type="text" class="border-1 border-gray-300 rounded-md" value="{{$agenda->tempat}}" required />
            </div>

            <input type="hidden" value="{{auth()->user()->id}}" name="id_user"/>

            <div class="flex flex-col gap-2">
                <x-bladewind::button can_submit="true" class="py-3 mt-6 text-center rounded-md">
                    Simpan
                </x-bladewind::button>
            </div>
        </form>
    </div>

    
</x-dashboard-layout>