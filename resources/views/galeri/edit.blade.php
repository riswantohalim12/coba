<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('galeri.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Ubah Galeri</h1>
        </div>

        <form method="POST" action="{{route('galeri.update', $galeri->id)}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Judul Galeri')" />
                <input name="judul" type="text" class="border-1 border-gray-300 rounded-md" value="{{$galeri->judul}}" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Tanggal Galeri')" />
                <input name="tanggal" type="date" class="border-1 border-gray-300 rounded-md" value="{{$galeri->tanggal}}" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Gambar')" />
                <img class="mx-auto" src="{{asset('/images/galeri/'.$galeri->gambar)}}"/>
                <x-bladewind::filepicker
                    name="gambar"
                    required="true"
                    placeholder="Upload Gambar"  />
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