
@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-indigo-500">Workspace</p>
            <h2 class="text-2xl font-semibold text-slate-900">All Tasks</h2>
        </div>

        <a href="{{ route('tasks.create') }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
            Create New Task
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (empty($tasks))
        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
            No tasks yet. Start by creating one.
        </div>
    @else
        <div class="grid gap-4">
            @foreach($tasks as $task)
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">{{ $task['title'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">{{ $task['description'] }}</p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('tasks.show', $task['id']) }}" class="rounded-full border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600">
                                View
                            </a>
                            <a href="{{ route('tasks.edit', $task['id']) }}" class="rounded-full bg-slate-900 px-3 py-2 text-sm font-medium text-white transition hover:bg-slate-700">
                                Edit
                            </a>
                            <form action="{{ route('tasks.destroy', $task['id']) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-rose-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-rose-700">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection