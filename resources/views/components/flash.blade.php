@if (session('status'))
    <div class="mb-5 flex items-start gap-2 rounded-lg border border-leaf-100 bg-leaf-50 px-4 py-3 text-sm text-leaf-700" role="status"><x-icon name="check" /> {{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="mb-5 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"><x-icon name="triangle-alert" /> {{ $errors->first() }}</div>
@endif
