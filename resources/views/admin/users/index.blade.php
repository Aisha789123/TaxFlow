@extends('layouts.app', ['title' => 'Gebruikers'])

@section('content')
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-indigo-950">Gebruikers</h1>
            <p class="mt-1 text-slate-600">Bekijk, blokkeer of verwijder accounts.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            &larr; Naar beheeroverzicht
        </a>
    </div>

    <div class="mt-6 rounded-2xl bg-white border border-indigo-100 shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-indigo-50 text-left text-indigo-950">
                <tr>
                    <th class="px-5 py-3 font-semibold">Naam</th>
                    <th class="px-5 py-3 font-semibold">E-mailadres</th>
                    <th class="px-5 py-3 font-semibold">Rol</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold text-right">Acties</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-5 py-3 font-medium text-slate-800">{{ $user->name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $user->isAdmin() ? 'Beheerder' : 'Gebruiker' }}</td>
                        <td class="px-5 py-3">
                            @if ($user->isBlocked())
                                <span class="rounded-full bg-red-50 border border-red-200 px-2.5 py-0.5 text-xs font-semibold text-red-700">Geblokkeerd</span>
                            @else
                                <span class="rounded-full bg-teal-50 border border-teal-200 px-2.5 py-0.5 text-xs font-semibold text-teal-800">Actief</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            {{-- Admins (including yourself) cannot be blocked or deleted. --}}
                            @if (! $user->isAdmin())
                                <div class="flex justify-end gap-2">
                                    @if ($user->isBlocked())
                                        <form method="POST" action="{{ route('admin.users.unblock', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-full border border-indigo-950 px-4 py-1.5 text-sm font-semibold text-indigo-950 transition hover:bg-indigo-950 hover:text-white">
                                                Deblokkeren
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.block', $user) }}"
                                            data-confirm="Weet u zeker dat u deze gebruiker wilt blokkeren?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-full border border-slate-300 px-4 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                                                Blokkeren
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                        data-confirm="Weet u zeker dat u deze gebruiker wilt verwijderen? Dit kan niet ongedaan worden gemaakt.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-200 px-4 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50">
                                            Verwijderen
                                        </button>
                                    </form>
                                </div>
                            @else
                                <p class="text-right text-xs text-slate-400">Geen acties</p>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-500">Er zijn nog geen gebruikers.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
