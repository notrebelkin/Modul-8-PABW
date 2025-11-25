    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl">Edit File</h2>
        </x-slot>

        <div class="max-w-3xl mx-auto bg-white p-6 mt-6 rounded shadow">

            <h3 class="text-lg font-semibold mb-4">File Lama</h3>

            @php
                $isImage = Str::endsWith(strtolower($file->filename), ['jpg','jpeg','png','gif','webp']);
            @endphp

            {{-- Preview file lama --}}
            @if($isImage)
                <img src="{{ asset('storage/' . $file->filepath) }}"
                    class="w-48 h-48 object-cover rounded border mb-4">
            @else
                <a href="{{ asset('storage/' . $file->filepath) }}" class="text-blue-600 underline" target="_blank">
                    Lihat File
                </a>
            @endif

            <form action="{{ route('upload.update', $file->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>File lama: {{ $file->filename }}</p>

        <label>Upload File Baru:</label>
        <input type="file" name="file" required>

        <button type="submit">Update</button>
    </form>



        </div>
    </x-app-layout>
