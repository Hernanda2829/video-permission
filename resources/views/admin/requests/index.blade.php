@extends('layouts.app')

@section('content')
<div class="mt-8">
    <h2 class="text-2xl font-semibold mb-6">Video Requests</h2>

    <a href="{{ route('admin.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded mb-4 inline-block">
        Back to Dashboard
    </a>

    @if(session('success'))
        <div class="bg-green-100 p-3 text-green-700 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded shadow">
        <table class="min-w-full border rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Customer</th>
                    <th class="px-4 py-2 text-left">Video Requested</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $req)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $req->user->name }}</td>
                    <td class="px-4 py-2">{{ $req->video->title }}</td>
                    <td class="px-4 py-2 capitalize">{{ $req->status }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        @if($req->status === 'pending')
                            <form method="POST" action="{{ route('admin.requests.approve', $req->id) }}">
                                @csrf
                                <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                    Approve
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('admin.requests.deny', $req->id) }}">
                                @csrf
                                <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                    Deny
                                </button>
                            </form>
                        @else
                            <span class="text-gray-600">Done</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-3 text-center">No requests found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
