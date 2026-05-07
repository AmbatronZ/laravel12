<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $partner ? 'Edit' : 'Add' }} Partner — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .input {
            width: 100%;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
            color: #1e293b;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fff;
        }
        .input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        label { font-size: 0.8rem; font-weight: 600; color: #475569; display: block; margin-bottom: 0.4rem; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-56 bg-[#0F172A] flex flex-col shrink-0">
            <div class="px-6 py-6 border-b border-white/10">
                <span class="font-extrabold text-white text-lg tracking-tight">
                    Renova<span class="text-blue-400">SIMS</span>
                </span>
                <p class="text-xs text-slate-500 mt-0.5 font-mono">Admin Panel</p>
            </div>
            <nav class="flex-1 px-3 py-4 flex flex-col gap-1">
                <a href="{{ route('admin.partners.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold">
                    🤝 Partners
                </a>
                <a href="{{ route('about') }}"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white text-sm transition-colors">
                    🌐 View Site
                </a>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1 p-8">

            <div class="max-w-xl">
                {{-- Header --}}
                <div class="mb-8">
                    <a href="{{ route('admin.partners.index') }}"
                       class="text-xs text-slate-400 hover:text-slate-600 font-mono mb-3 inline-flex items-center gap-1">
                        ← Back to list
                    </a>
                    <h1 class="text-2xl font-extrabold text-slate-800">
                        {{ $partner ? 'Edit Partner' : 'Add New Partner' }}
                    </h1>
                    <p class="text-sm text-slate-500 mt-0.5">
                        {{ $partner ? 'Update partner information below.' : 'Fill in the details to add a new partner.' }}
                    </p>
                </div>

                {{-- Error messages --}}
                @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-600">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Form --}}
                <form action="{{ $partner ? route('admin.partners.update', $partner) : route('admin.partners.store') }}"
                      method="POST" enctype="multipart/form-data"
                      class="bg-white border border-slate-200 rounded-2xl p-7 shadow-sm space-y-5">
                    @csrf
                    @if($partner) @method('PUT') @endif

                    {{-- Name --}}
                    <div>
                        <label>Company Name <span class="text-red-400">*</span></label>
                        <input type="text" name="name" class="input"
                               value="{{ old('name', $partner->name ?? '') }}"
                               placeholder="e.g. Google, Tokopedia, Gojek">
                    </div>

                    {{-- Logo --}}
                    <div>
                        <label>Logo {{ $partner ? '(leave empty to keep current)' : '*' }}</label>

                        @if($partner && $partner->logo)
                        <div class="mb-3 flex items-center gap-3">
                            <div class="w-20 h-12 bg-slate-100 rounded-lg border border-slate-200 flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('storage/' . $partner->logo) }}"
                                     alt="{{ $partner->name }}" class="max-w-full max-h-full object-contain p-1">
                            </div>
                            <span class="text-xs text-slate-400 font-mono">Current logo</span>
                        </div>
                        @endif

                        <input type="file" name="logo" accept="image/*" class="input" style="padding: 0.45rem 0.9rem;"
                               id="logoInput" onchange="previewLogo(this)">
                        <div id="logoPreview" class="mt-3 hidden">
                            <p class="text-xs text-slate-400 mb-1">Preview:</p>
                            <div class="w-20 h-12 bg-slate-100 rounded-lg border border-slate-200 flex items-center justify-center overflow-hidden">
                                <img id="previewImg" src="" class="max-w-full max-h-full object-contain p-1">
                            </div>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">PNG, JPG, SVG, WebP. Max 2MB.</p>
                    </div>

                    {{-- Website --}}
                    <div>
                        <label>Website URL <span class="text-slate-400 font-normal">(optional)</span></label>
                        <input type="url" name="website" class="input"
                               value="{{ old('website', $partner->website ?? '') }}"
                               placeholder="https://example.com">
                    </div>

                    {{-- Order --}}
                    <div>
                        <label>Display Order <span class="text-slate-400 font-normal">(smaller = first)</span></label>
                        <input type="number" name="order" class="input" min="0"
                               value="{{ old('order', $partner->order ?? 0) }}"
                               placeholder="0">
                    </div>

                    {{-- Status --}}
                    <div class="flex items-center gap-3 py-1">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" id="is_active"
                               class="w-4 h-4 accent-blue-600"
                               {{ old('is_active', $partner->is_active ?? true) ? 'checked' : '' }}>
                        <label for="is_active" class="mb-0 cursor-pointer text-slate-700">
                            Show on public page (Active)
                        </label>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm px-6 py-2.5 rounded-xl transition-colors shadow-sm">
                            {{ $partner ? '💾 Save Changes' : '➕ Add Partner' }}
                        </button>
                        <a href="{{ route('admin.partners.index') }}"
                           class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        function previewLogo(input) {
            const preview = document.getElementById('logoPreview');
            const img = document.getElementById('previewImg');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { img.src = e.target.result; preview.classList.remove('hidden'); };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>
</html>