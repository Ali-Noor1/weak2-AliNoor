@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-indigo-500">Task Details</p>
        <h2 class="mt-2 text-2xl font-semibold text-slate-900">Task #{{ $id }}</h2>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm leading-6 text-slate-600">
                This task is now styled and ready for review, editing, or completion.
            </p>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('tasks.index') }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600">
                Back to Tasks
            </a>
            <a href="{{ route('tasks.edit', $id) }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700">
                Edit Task
            </a>
        </div>
    </div>
</div>
@endsection