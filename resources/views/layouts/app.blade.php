<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-slate-200 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            <header class="mb-8 flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-sm backdrop-blur sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-indigo-500">Task Tracker</p>
                    <h1 class="text-3xl font-semibold text-slate-900">Keep your work moving</h1>
                </div>

                <nav class="flex flex-wrap gap-3">
                    <a href="{{ route('tasks.index') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700">All Tasks</a>
                    <a href="{{ route('tasks.create') }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600">New Task</a>
                </nav>
            </header>

            <main class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>