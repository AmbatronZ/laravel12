<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Our Partners</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

    {{-- SIDEBAR + LAYOUT --}}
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
                <a href="{{ route('admin.terms.index') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white text-sm transition-colors">
                    📄 Terms & Conditions
                </a>
                <a href="{{ route('about') }}"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white text-sm transition-colors">
                    🌐 View Site
                </a>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1 p-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800">Our Partners</h1>
                    <p class="text-sm text-slate-500 mt-0.5 font-mono">Manage company logos shown on the public page</p>
                </div>
                <a href="{{ route('admin.partners.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors shadow-sm">
                    + Add Partner
                </a>
            </div>

            {{-- Flash message --}}
            @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-5 py-3 rounded-xl">
                ✅ {{ session('success') }}
            </div>
            @endif

            {{-- Empty state --}}
            @if($partners->isEmpty())
            <div class="bg-white border border-slate-200 rounded-2xl p-16 text-center">
                <p class="text-4xl mb-3">🤝</p>
                <p class="text-slate-600 font-semibold">No partners yet</p>
                <p class="text-slate-400 text-sm mt-1">Add your first partner logo to get started.</p>
                <a href="{{ route('admin.partners.create') }}"
                   class="inline-block mt-5 bg-blue-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-blue-700 transition-colors">
                    + Add Partner
                </a>
            </div>
            @else

            {{-- Table --}}
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50">
                            <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">#</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Logo</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Name</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Website</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Order</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($partners as $i => $partner)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 text-slate-400 font-mono text-xs">{{ $i + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="w-16 h-10 bg-slate-100 rounded-lg overflow-hidden flex items-center justify-center border border-slate-200">
                                    <img src="{{ asset('storage/' . $partner->logo) }}"
                                         alt="{{ $partner->name }}"
                                         class="max-w-full max-h-full object-contain p-1">
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $partner->name }}</td>
                            <td class="px-6 py-4">
                                @if($partner->website)
                                    <a href="{{ $partner->website }}" target="_blank"
                                       class="text-blue-500 hover:underline font-mono text-xs truncate max-w-[160px] block">
                                        {{ $partner->website }}
                                    </a>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($partner->is_active)
                                    <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">Active</span>
                                @else
                                    <span class="bg-slate-100 text-slate-500 text-xs font-semibold px-2.5 py-1 rounded-full">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono text-slate-400 text-xs">{{ $partner->order }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.partners.edit', $partner) }}"
                                       class="text-xs bg-blue-50 text-blue-600 hover:bg-blue-100 font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST"
                                          onsubmit="return confirm('Hapus partner {{ $partner->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs bg-red-50 text-red-500 hover:bg-red-100 font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </main>
    </div>

</body>
</html>