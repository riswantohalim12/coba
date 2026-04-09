<div class="flex flex-col bg-clip-border bg-white text-gray-700 h-[calc(100vh-2rem)] w-full max-w-[20rem] p-4 shadow-xl shadow-blue-gray-900/5">
  <nav class="flex flex-col gap-1 min-w-[240px] p-2 font-sans text-base font-normal text-gray-700 h-[70vh] overflow-y-scroll">



    @can('admin')
    <small>- Konten -</small>
    <a href="{{route('agenda.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('agenda.index') || Route::is('agenda.edit') || Route::is('agenda.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24">
          <path fill="currentColor" d="M19 19H5V8h14m-3-7v2H8V1H6v2H5c-1.11 0-2 .89-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-1V1m-1 11h-5v5h5z" />
        </svg>
      </div>Agenda
    </a>

    <a href="{{route('pengumuman.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('pengumuman.index') || Route::is('pengumuman.edit') || Route::is('pengumuman.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24">
          <path fill="currentColor" d="M12 8H4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h1v4a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-4h3l5 4V4zm9.5 4c0 1.71-.96 3.26-2.5 4V8c1.53.75 2.5 2.3 2.5 4" />
        </svg>
      </div>Pengumuman
    </a>

    <a href="{{route('galeri.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('galeri.index') || Route::is('galeri.edit') || Route::is('galeri.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"><path fill="currentColor" d="M3 19q-.825 0-1.412-.587T1 17V7q0-.825.588-1.412T3 5h10q.825 0 1.413.588T15 7v10q0 .825-.587 1.413T13 19zm15-8q-.425 0-.712-.288T17 10V6q0-.425.288-.712T18 5h4q.425 0 .713.288T23 6v4q0 .425-.288.713T22 11zM4 15h8l-2.625-3.5L7.5 14l-1.375-1.825zm14 4q-.425 0-.712-.288T17 18v-4q0-.425.288-.712T18 13h4q.425 0 .713.288T23 14v4q0 .425-.288.713T22 19z"/></svg>
      </div>Galeri
    </a>

    <small>- Akademik -</small>
    <a href="{{route('guru.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('guru.index') || Route::is('guru.edit') || Route::is('guru.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"><path fill="currentColor" d="M20 17a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H9.46c.35.61.54 1.3.54 2h10v11h-9v2m4-10v2H9v13H7v-6H5v6H3v-8H1.5V9a2 2 0 0 1 2-2zM8 4a2 2 0 0 1-2 2a2 2 0 0 1-2-2a2 2 0 0 1 2-2a2 2 0 0 1 2 2"/></svg>
      </div>Data Guru
    </a>
    <a href="{{route('kelas.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('kelas.index') || Route::is('kelas.edit') || Route::is('kelas.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"><path fill="currentColor" d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2M6 4h5v8l-2.5-1.5L6 12z"/></svg>
      </div>Data Kelas
    </a>
    <a href="{{route('siswa.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('siswa.index') || Route::is('siswa.edit') || Route::is('siswa.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 256 256"><path fill="currentColor" d="m226.53 56.41l-96-32a8 8 0 0 0-5.06 0l-96 32A8 8 0 0 0 24 64v80a8 8 0 0 0 16 0V75.1l33.59 11.19a64 64 0 0 0 20.65 88.05c-18 7.06-33.56 19.83-44.94 37.29a8 8 0 1 0 13.4 8.74C77.77 197.25 101.57 184 128 184s50.23 13.25 65.3 36.37a8 8 0 0 0 13.4-8.74c-11.38-17.46-27-30.23-44.94-37.29a64 64 0 0 0 20.65-88l44.12-14.7a8 8 0 0 0 0-15.18ZM176 120a48 48 0 1 1-86.65-28.45l36.12 12a8 8 0 0 0 5.06 0l36.12-12A47.9 47.9 0 0 1 176 120m-48-32.43L57.3 64L128 40.43L198.7 64Z"/></svg>
      </div>Data Siswa
    </a>
    <a href="{{route('mapel.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('mapel.index') || Route::is('mapel.edit') || Route::is('mapel.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"><path fill="currentColor" d="M4 19v-2h10v2zm0-4v-2h16v2zm0-4V9h16v2zm0-4V5h16v2z"/></svg>
      </div>Mata Pelajaran
    </a>
    <a href="{{route('nilai-mapel.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('nilai-mapel.index') || Route::is('nilai-mapel.edit') || Route::is('nilai-mapel.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"><path fill="currentColor" d="M10.125 20H4q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v6h-2.725l-4.325 4.325l-2.85-2.8l-4.225 4.225zm4.825 2l-4.25-4.25l1.4-1.4l2.85 2.8l5.65-5.65l1.4 1.45zM4 8v4h16V8z"/></svg>
      </div>Nilai Siswa
    </a>
    @endcan


    
    @can('guru')
    <small>- Akademik -</small>
    <a href="{{route('nilai-mapel.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('nilai-mapel.index') || Route::is('nilai-mapel.edit') || Route::is('nilai-mapel.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"><path fill="currentColor" d="M10.125 20H4q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v6h-2.725l-4.325 4.325l-2.85-2.8l-4.225 4.225zm4.825 2l-4.25-4.25l1.4-1.4l2.85 2.8l5.65-5.65l1.4 1.45zM4 8v4h16V8z"/></svg>
      </div>Nilai Siswa
    </a>
    @endcan

    @can('siswa')
    <small>- Akademik -</small>
    <a href="{{route('nilai-mapel.index')}}" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('nilai-mapel.index') || Route::is('nilai-mapel.edit') || Route::is('nilai-mapel.create') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"><path fill="currentColor" d="M10.125 20H4q-.825 0-1.412-.587T2 18V6q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v6h-2.725l-4.325 4.325l-2.85-2.8l-4.225 4.225zm4.825 2l-4.25-4.25l1.4-1.4l2.85 2.8l5.65-5.65l1.4 1.45zM4 8v4h16V8z"/></svg>
      </div>Nilai Siswa
    </a>
    @endcan

    <small>- Sistem -</small>
    <a href="/profile" role="button" tabindex="0" class="flex items-center w-full p-3 {{Route::is('profile.edit') ? 'bg-blue-500 text-white' : ''}} rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="h-5 w-5">
          <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0021.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 003.065 7.097A9.716 9.716 0 0012 21.75a9.716 9.716 0 006.685-2.653zm-12.54-1.285A7.486 7.486 0 0112 15a7.486 7.486 0 015.855 2.812A8.224 8.224 0 0112 20.25a8.224 8.224 0 01-5.855-2.438zM15.75 9a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" clip-rule="evenodd"></path>
        </svg>
      </div>Profile
    </a>

    <div role="button" tabindex="0" class="flex items-center w-full p-3 rounded-lg text-start leading-tight transition-all outline-none text-ind-black hover:text-gray-800 hover:bg-blue-500 hover:text-white">
      <div class="grid place-items-center mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="h-5 w-5">
          <path fill-rule="evenodd" d="M12 2.25a.75.75 0 01.75.75v9a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM6.166 5.106a.75.75 0 010 1.06 8.25 8.25 0 1011.668 0 .75.75 0 111.06-1.06c3.808 3.807 3.808 9.98 0 13.788-3.807 3.808-9.98 3.808-13.788 0-3.808-3.807-3.808-9.98 0-13.788a.75.75 0 011.06 0z" clip-rule="evenodd"></path>
        </svg>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf

        <a :href="route('logout')" onclick="event.preventDefault();
                                this.closest('form').submit();">
          {{ __('Log Out') }}
        </a>
      </form>
    </div>
  </nav>
</div>