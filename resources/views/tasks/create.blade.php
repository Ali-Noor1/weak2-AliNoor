@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-indigo-500">Create</p>
        <h2 class="text-2xl font-semibold text-slate-900">Create New Task</h2>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-5 rounded-2xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
        @csrf

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Task Title</label>
            <input
                type="text"
                name="title"
                placeholder="Enter task title"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Description</label>
            <textarea
                name="description"
                rows="5"
                placeholder="Enter description"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            ></textarea>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">Cancel</a>
            <button type="submit" class="rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Save Task
            </button>
        </div>
    </form>
</div>
@endsection