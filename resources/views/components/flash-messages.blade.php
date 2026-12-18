@if (session('status'))
    <div class="mb-5 flex items-start rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <span class="mr-2 font-semibold">Listo</span><span>{{ session('status') }}</span>
    </div>
@endif
@if (session('error'))
    <div class="mb-5 flex items-start rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <span class="mr-2 font-semibold">Atención</span><span>{{ session('error') }}</span>
    </div>
@endif
@if ($errors->any())
    <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
