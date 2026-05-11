<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ ($status ?? '') === 'vault' ? __('The Vault: Deleted Memories') : __('The Nexus: My External Brain') }} 🌟
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        <aside class="w-64 bg-white shadow-md border-r">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-800">Menu</h2>
            </div>
            <nav class="mt-2">
                <a href="{{ route('nexus.index', ['status' => 'all']) }}" 
                   class="block py-3 px-6 transition {{ ($status ?? 'all') == 'all' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">Home</a>
                <a href="{{ route('nexus.index', ['status' => 'todo']) }}" 
                   class="block py-3 px-6 transition {{ ($status ?? '') == 'todo' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">To Do</a>
                <a href="{{ route('nexus.index', ['status' => 'in_progress']) }}" 
                   class="block py-3 px-6 transition {{ ($status ?? '') == 'in_progress' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">In Progress</a>
                <a href="{{ route('nexus.index', ['status' => 'completed']) }}" 
                   class="block py-3 px-6 transition {{ ($status ?? '') == 'completed' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">Completed</a>
                <hr class="my-4 border-gray-200">
                <a href="{{ route('tasks.vault') }}" 
                   class="block py-3 px-6 transition {{ ($status ?? '') == 'vault' ? 'bg-red-600 text-white' : 'text-red-600 hover:bg-red-50 font-medium' }}">🗑️ The Vault</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow-sm p-6">
                @if(($status ?? '') !== 'vault')
                    <form action="{{ route('tasks.store') }}" method="POST" class="mb-8 flex flex-wrap gap-4 items-end">
                        @csrf
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Task Name</label>
                            <input type="text" name="task_name" class="border-gray-300 rounded-md shadow-sm w-full" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Priority</label>
                            <select name="priority" class="border-gray-300 rounded-md shadow-sm">
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Deadline</label>
                            <input type="date" name="deadline" class="border-gray-300 rounded-md shadow-sm">
                        </div>
                        <input type="hidden" name="status" value="todo">
                        <button type="submit" class="bg-gray-800 hover:bg-black text-white font-bold py-2 px-6 rounded transition h-[42px]">Add Task</button>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">S.N.</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Task Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Priority</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Deadline</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($tasks as $index => $task)
                                    <tr x-data="{ editing: false }" class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $index + 1 }}.</td>
                                        <td class="px-6 py-4">
                                            <div x-show="!editing" class="flex items-center gap-2">
                                                <form action="{{ route('tasks.star', $task) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="text-xl hover:scale-110 transition">{{ $task->is_starred ? '⭐' : '☆' }}</button>
                                                </form>
                                                <span class="text-sm font-medium text-gray-900">{{ $task->task_name }}</span>
                                            </div>
                                            <form x-show="editing" id="update-form-{{ $task->id }}" action="{{ route('tasks.update', $task) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="text" name="task_name" value="{{ $task->task_name }}" class="border-gray-300 rounded px-2 py-1 text-sm w-full">
                                                <select name="status" class="text-xs rounded border-gray-300 py-1 w-full mt-2">
                                                    <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>To Do</option>
                                                    <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div x-show="!editing">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-md {{ $task->priority == 'High' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                                    {{ $task->priority }}
                                                </span>
                                            </div>
                                            <select x-show="editing" name="priority" form="update-form-{{ $task->id }}" class="text-xs rounded border-gray-300 w-full">
                                                <option value="Low" {{ $task->priority == 'Low' ? 'selected' : '' }}>Low</option>
                                                <option value="Medium" {{ $task->priority == 'Medium' ? 'selected' : '' }}>Medium</option>
                                                <option value="High" {{ $task->priority == 'High' ? 'selected' : '' }}>High</option>
                                            </select>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <span x-show="!editing">{{ $task->deadline ? $task->deadline->format('Y-m-d') : 'No deadline' }}</span>
                                            <input x-show="editing" type="date" name="deadline" form="update-form-{{ $task->id }}" value="{{ $task->deadline ? $task->deadline->format('Y-m-d') : '' }}" class="text-xs rounded border-gray-300 w-full">
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-center gap-2" style="min-width: 180px;">
                                                <button @click="editing = !editing" type="button" class="bg-emerald-600 text-white px-3 py-1 rounded text-xs hover:bg-emerald-700">
                                                    <span x-text="editing ? 'Cancel' : 'Update'">Update</span>
                                                </button>
                                                <button x-show="editing" type="submit" form="update-form-{{ $task->id }}" class="bg-blue-500 text-white px-3 py-1 rounded text-xs">Save</button>
                                                <form x-show="!editing" action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Move to Vault?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">Remove</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">The Nexus is clear! 😴</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700 uppercase tracking-wider">Archived in The Vault</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-red-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-red-700 uppercase">S.N.</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-red-700 uppercase">Task Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-red-700 uppercase">Deleted On</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-red-700 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($tasks as $index => $task)
                                    <tr class="hover:bg-red-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}.</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-400 line-through italic">
                                            {{ $task->task_name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $task->deleted_at->format('M d, Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('tasks.restore', $task->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded text-xs font-bold transition shadow-sm">
                                                    Restore
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">The Vault is empty. No ghosts here! 👻</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </main>
    </div>
</x-app-layout>