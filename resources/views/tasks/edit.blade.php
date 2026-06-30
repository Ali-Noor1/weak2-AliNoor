@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-indigo-500">Edit</p>
        <h2 class="text-2xl font-semibold text-slate-900">Edit Task</h2>
    </div>

    <form action="{{ route('tasks.update', $id) }}" method="POST" class="space-y-5 rounded-2xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Task Title</label>
            <input
                type="text"
                name="title"
                value="Sample Task"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Description</label>
            <textarea
                name="description"
                rows="5"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            >Sample Description</textarea>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-slate-600 transition hover:text-indigo-600">Cancel</a>
            <button type="submit" class="rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Update Task
            </button>
        </div>
    </form>
</div>
@endsection