@extends('layouts.app')
@section('title', 'Users — Admin')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Users</h1>
    <a href="{{ route('admin.dashboard') }}"
       class="text-sm text-gray-500 hover:text-gray-800">
        ← Admin Dashboard
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Name</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Email</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Plan</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">
                    Reviews Used
                </th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">
                    Total Reviews
                </th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">
                    Change Plan
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $user->name }}
                        @if($user->is_admin)
                            <span class="text-xs bg-red-100 text-red-700
                                         px-1.5 py-0.5 rounded ml-1">
                                admin
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            {{ $user->plan === 'forge'
                                ? 'bg-purple-100 text-purple-700'
                                : ($user->plan === 'ignite'
                                    ? 'bg-blue-100 text-blue-700'
                                    : 'bg-gray-100 text-gray-600') }}">
                            {{ $user->planLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $user->reviews_this_month }}
                        @if(!$user->isUnlimited())
                            / {{ $user->monthlyLimit() }}
                        @else
                            / ∞
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $user->reviews_count }}
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST"
                              action="{{ route('admin.users.update-plan', $user) }}"
                              class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="plan"
                                    class="border border-gray-300 rounded-lg
                                           px-2 py-1 text-xs focus:outline-none
                                           focus:ring-2 focus:ring-indigo-500">
                                <option value="spark"
                                    {{ $user->plan === 'spark' ? 'selected' : '' }}>
                                    ✨ Spark
                                </option>
                                <option value="ignite"
                                    {{ $user->plan === 'ignite' ? 'selected' : '' }}>
                                    🔥 Ignite
                                </option>
                                <option value="forge"
                                    {{ $user->plan === 'forge' ? 'selected' : '' }}>
                                    ⚒️ Forge
                                </option>
                            </select>
                            <button type="submit"
                                    class="px-3 py-1 bg-indigo-600 text-white
                                           text-xs rounded-lg hover:bg-indigo-700
                                           transition">
                                Save
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $users->links() }}
    </div>
</div>

@endsection