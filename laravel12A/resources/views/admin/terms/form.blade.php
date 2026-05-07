<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $term ? 'Edit Terms' : 'Add Terms' }} — Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .input {
            width: 100%;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            color: #1e293b;
            outline: none;
            transition: 0.2s;
            background: white;
        }

        .input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.45rem;
        }
    </style>

</head>

<body class="bg-slate-50 min-h-screen">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-56 bg-[#0F172A] flex flex-col shrink-0">

        <div class="px-6 py-6 border-b border-white/10">

            <span class="font-extrabold text-white text-lg tracking-tight">
                Renova<span class="text-blue-400">SIMS</span>
            </span>

            <p class="text-xs text-slate-500 mt-0.5 font-mono">
                Admin Panel
            </p>

        </div>

        <nav class="flex-1 px-3 py-4 flex flex-col gap-1">

            <a href="{{ route('admin.partners.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white text-sm transition-colors">

                🤝 Partners

            </a>

            <a href="{{ route('admin.terms.index') }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold">

                📄 Terms & Conditions

            </a>

        </nav>

    </aside>

    {{-- MAIN --}}
    <main class="flex-1 p-8">

        <div class="max-w-3xl">

            {{-- HEADER --}}
            <div class="mb-8">

                <a href="{{ route('admin.terms.index') }}"
                   class="text-xs text-slate-400 hover:text-slate-600 font-mono mb-3 inline-flex items-center gap-1">

                    ← Back to list

                </a>

                <h1 class="text-2xl font-extrabold text-slate-800">

                    {{ $term ? 'Edit Terms' : 'Add New Terms' }}

                </h1>

                <p class="text-sm text-slate-500 mt-1">

                    {{ $term
                        ? 'Update terms and conditions below.'
                        : 'Create terms and conditions for Flutter app.' }}

                </p>

            </div>

            {{-- ERROR --}}
            @if($errors->any())

            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-600">

                <ul class="list-disc list-inside space-y-1">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif

            {{-- FORM --}}
            <form
                action="{{ $term
                    ? route('admin.terms.update', $term)
                    : route('admin.terms.store') }}"
                method="POST"
                class="bg-white border border-slate-200 rounded-2xl p-7 shadow-sm space-y-5">

                @csrf

                @if($term)
                    @method('PUT')
                @endif

                {{-- TITLE --}}
                <div>

                    <label>
                        Terms Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="input"
                        placeholder="e.g. User Agreement"
                        value="{{ old('title', $term->title ?? '') }}">

                </div>

                {{-- CONTENT --}}
                <div>

                    <label>
                        Terms Content
                    </label>

                    <textarea
                        name="content"
                        rows="10"
                        class="input resize-none"
                        placeholder="Write terms and conditions here...">{{ old('content', $term->content ?? '') }}</textarea>

                </div>

                {{-- ACTIVE --}}
                <div class="flex items-center gap-3 py-1">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="w-4 h-4 accent-blue-600"
                        {{ old('is_active', $term->is_active ?? true) ? 'checked' : '' }}>

                    <label class="mb-0 cursor-pointer text-slate-700">

                        Active

                    </label>

                </div>

                {{-- BUTTON --}}
                <div class="flex gap-3 pt-2">

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm px-6 py-2.5 rounded-xl transition-colors shadow-sm">

                        {{ $term ? '💾 Save Changes' : '➕ Add Terms' }}

                    </button>

                    <a href="{{ route('admin.terms.index') }}"
                       class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>