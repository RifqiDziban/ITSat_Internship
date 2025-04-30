@extends('components.user-layout')

@section('content')
<div class="bg-gray-100 p-6">
    <label class="font-bold text-black block mb-2">Sertifikat</label>
    <div class="rounded-xl border border-gray-300 overflow-hidden w-full max-w-md">
      <div class="bg-white h-40 px-4 py-3">
      </div>
      <div class="bg-gray-300 flex justify-end items-center h-10 px-4">
        <button type="button">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
          </svg>
        </button>
      </div>
    </div>
  </div>
</div>
@endsection