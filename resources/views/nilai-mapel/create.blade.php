<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('nilai-mapel.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Tambah Nilai Siswa</h1>
        </div>

        <form method="POST" action="{{route('nilai-mapel.store')}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="id_guru" value="{{ auth()->user()->guru->id }}">
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Pilih Mata Pelajaran')" />
                <select name="id_mapel" class="border-1 border-gray-300 rounded-md" required >
                    <option value="" selected disabled>Pilih Mata Pelajaran</option>
                    @foreach($mapel as $m)
                        <option value="{{$m->id}}">{{$m->nama}}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Pilih Kelas')" />
                <select id="select-kelas" name="id_kelas" class="border-1 border-gray-300 rounded-md" required >
                    <option value="" selected disabled>Pilih Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{$k->id}}">{{$k->nama}}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Pilih Siswa')" />
                <select id="select-siswa" name="id_siswa" class="border-1 border-gray-300 rounded-md" required >

                </select>
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Semester')" />
                <input name="semester" type="number" class="border-1 border-gray-300 rounded-md" required />
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nilai Tugas')" />
                <input name="nilai_tugas" type="number" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nilai Ulangan')" />
                <input name="nilai_ulangan" type="number" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nilai Akhir')" />
                <input name="nilai_akhir" type="number" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2">
                <x-bladewind::button can_submit="true" class="py-3 mt-6 text-center rounded-md">
                    Simpan
                </x-bladewind::button>
            </div>
        </form>
    </div>
    <script>
        
        let selectKelas = document.getElementById('select-kelas');
        let selectSiswa = document.getElementById('select-siswa');

        selectKelas.addEventListener('change', function(){
            let id_kelas = selectKelas.value;
            fetch('/siswa/kelas/' + id_kelas)
            .then(res => res.json())
            .then(data => {
                selectSiswa.innerHTML = '';
                data.forEach(siswa => {
                    selectSiswa.innerHTML += `<option value="${siswa.id}">${siswa.nama}</option>`;
                })
            })
        })  

    </script>


</x-dashboard-layout>