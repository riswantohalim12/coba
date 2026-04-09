<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('siswa.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Siswa Kelas</h1>
        </div>

        <form method="POST" action="{{route('siswa.update', $siswa->id)}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nama Siswa')" />
                <input name="nama" type="text" class="border-1 border-gray-300 rounded-md" required value="{{$siswa->nama}}"/>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('NIS')" />
                <input name="nis" type="text" class="border-1 border-gray-300 rounded-md" required value="{{$siswa->nis}}"/>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Kelas')" />
                <select name="id_kelas" class="border-1 border-gray-300 rounded-md" required >
                    @foreach($kelas as $k)
                        <option value="{{$k->id}}" {{$k->id == $siswa->id_kelas ? 'selected' : ''}}>{{$k->nama}}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2">
                <x-bladewind::button can_submit="true" class="py-3 mt-6 text-center rounded-md">
                    Simpan
                </x-bladewind::button>
            </div>
        </form>
    </div>

    
</x-dashboard-layout>