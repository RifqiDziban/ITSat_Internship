@extends('components.user-layout')

@section('content')
<div class="container mx-auto px-4 py-8">
  <section class="flex flex-col gap-4 min-h-screen p-6">
      <div class="flex items-center justify-between bg-white rounded-2xl p-6 shadow-md">
          <div class="flex items-center gap-4">
            <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M12 4h4a2 2 0 012 2v14a2 2 0 01-2 2H8a2 2 0 01-2-2V6a2 2 0 012-2h4z"/>
            </svg>
              <div>
                  <h2 class="text-lg font-semibold text-gray-800">Nilai</h2>
                  <p class="text-gray-600 text-sm">Lihat dan Unduh Nilai Akhir anda selama magang</p>
              </div>
          </div>
            <a href="{{ route('nilai-user') }}" class="flex items-center justify-center w-8 h-8 rounded-full bg-white border hover:bg-gray-100">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
      </div>
      <div class="flex items-center justify-between bg-white rounded-2xl p-6 shadow-md">
          <div class="flex items-center gap-4">
            <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7H8m8 4H8m6 4H8m12 1V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14l4-2 4 2 4-2 4 2z"/>
            </svg>
              <div>
                  <h2 class="text-lg font-semibold text-gray-800">Sertifikat</h2>
                  <p class="text-gray-600 text-sm">Lihat dan Unduh Sertifikat</p>
              </div>
          </div>
          <a href="{{ route('sertifikat-user') }}" class="flex items-center justify-center w-8 h-8 rounded-full bg-white border hover:bg-gray-100">
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
              </svg>
          </a>
      </div>
  </section>
  </div>
@endsection
