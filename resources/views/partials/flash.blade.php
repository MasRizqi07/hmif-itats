@if(session('success'))
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 pt-4">
        <div role="alert" class="rounded-[12px] border border-band bg-band px-4 py-3 text-sm text-band-text flex items-start gap-2.5">
            <x-icon name="check-circle" size="18" class="text-on-band mt-0.5 shrink-0" />
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 pt-4">
        <div role="alert" class="rounded-[12px] border-2 border-primary bg-surface px-4 py-3 text-sm text-text flex items-start gap-2.5">
            <x-icon name="alert-circle" size="18" class="text-link mt-0.5 shrink-0" />
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 pt-4">
        <div role="alert" class="rounded-[12px] border-2 border-primary bg-surface px-4 py-3 text-sm text-text flex items-start gap-2.5">
            <x-icon name="alert-circle" size="18" class="text-link mt-0.5 shrink-0" />
            <div>
                <div class="font-semibold mb-1">Periksa kembali data yang dikirimkan:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
