<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('guru.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Ubah Guru</h1>
        </div>

        <form method="POST" action="{{route('guru.update', $guru->id)}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nama Guru')" />
                <input name="nama" type="text" value="{{$guru->nama}}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('NIP Guru')" />
                <input name="nip" type="text" value="{{$guru->nip}}" class="border-1 border-gray-300 rounded-md" required />
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Mata Pelajaran')" />
                <input name="mata_pelajaran" type="text" value="{{$guru->mata_pelajaran}}" class="border-1 border-gray-300 rounded-md" required />
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Jenis Kelamin')" />
                <select name="jenis_kelamin" class="border-1 border-gray-300 rounded-md" required >
                    <option value="Laki-laki" {{$guru->jenis_kelamin =='Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{$guru->jenis_kelamin =='Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Tempat Lahir')" />
                <input name="tempat_lahir" type="text" value="{{$guru->tempat_lahir}}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Tanggal Lahir')" />
                <input name="tanggal_lahir" type="date" value="{{$guru->tanggal_lahir}}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Foto')" />
                <img class="mx-auto" src="{{asset('/images/guru/'.$guru->foto)}}"/>
                <x-bladewind::filepicker
                    name="foto"
                    required="true"
                    placeholder="Upload Foto"  />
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