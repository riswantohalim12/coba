<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('nilai-mapel.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Ubah Nilai Siswa</h1>
        </div>

        <form method="POST" action="{{route('nilai-mapel.update', $data->id)}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id_guru" value="{{ auth()->user()->guru->id }}">
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Pilih Mata Pelajaran')" />
                <select name="id_mapel" class="border-1 border-gray-300 rounded-md" required >
                    @foreach($mapel as $m)
                        <option value="{{$m->id}}" {{$m->id == $data->id_mapel ? 'selected' : ''}}>{{$m->nama}}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Pilih Kelas')" />
                <select id="select-kelas" name="id_kelas" class="border-1 border-gray-300 rounded-md" required >
                    @foreach($kelas as $k)
                        <option value="{{$k->id}}" {{$k->id == $data->id_kelas ? 'selected' : ''}}>{{$k->nama}}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Pilih Siswa')" />
                <select id="select-siswa" name="id_siswa" class="border-1 border-gray-300 rounded-md" required >
                    @foreach($siswa as $s)
                        <option value="{{$s->id}}" {{$s->id == $data->id_siswa ? 'selected' : ''}}>{{$s->nama}}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Semester')" />
                <input name="semester" type="number" class="border-1 border-gray-300 rounded-md" required value="{{$data->semester}}"/>
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nilai Tugas')" />
                <input name="nilai_tugas" type="number" class="border-1 border-gray-300 rounded-md" required value="{{$data->nilai_tugas}}" />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nilai Ulangan')" />
                <input name="nilai_ulangan" type="number" class="border-1 border-gray-300 rounded-md" required value="{{$data->nilai_ulangan}}" />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nilai Akhir')" />
                <input name="nilai_akhir" type="number" class="border-1 border-gray-300 rounded-md" required value="{{$data->nilai_akhir}}" />
            </div>

            <div class="flex flex-col gap-2">
                <x-bladewind::button can_submit="true" class="py-3 mt-6 text-center rounded-md">
                    Simpan
                </x-bladewind::button>
            </div>
        </form>
    </div>

    
</x-dashboard-layout>