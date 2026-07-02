<div class="max-w-6xl mx-auto my-10 p-6 bg-white shadow-md rounded-lg dark:bg-gray-800">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b pb-4 dark:text-slate-100 ">
        <h2 class="text-2xl font-bold text-cyan-800 mb-4 md:mb-0 dark:text-cyan-400">Transaction / Service Management</h2>
        
        <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-2">
                <label class="text-sm font-bold text-cyan-700 dark:text-slate-100">Show rows:</label>
                <select wire:model.live="perPage" class="border border-cyan-300 bg-white text-cyan-900 rounded p-1.5 focus:ring-2 focus:ring-cyan-500 font-bold dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
            <button wire:click="create()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded shadow transition">
                + Add New Transaction
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-4 rounded shadow-sm">
            <p>{{ session('message') }}</p>
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded shadow border border-gray-200">
        <table class="min-w-full text-left border-collapse">
            <thead class="bg-cyan-800 text-white">
                <tr>
                    <th class="py-3 px-4 uppercase font-semibold text-sm w-16">ID</th>
                    <th class="py-3 px-4 uppercase font-semibold text-sm">Transaction Name (Uri ng Serbisyo)</th>
                    <th class="py-3 px-4 uppercase font-semibold text-sm w-48 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-200">
                @forelse($services as $service)
                <tr class="hover:bg-gray-50 dark:bg-gray-900 dark:hover:bg-gray-600 dark:text-gray-100">
                    <td class="py-3 px-4">{{ $service->id }}</td>
                    <td class="py-3 px-4 font-medium">{{ $service->name }}</td>
                    <td class="py-3 px-4 text-center space-x-2">
                        <button wire:click="edit({{ $service->id }})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">Edit</button>
                        <button wire:click="delete({{ $service->id }})" wire:confirm="Delete this transaction?" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm">Delete</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-4 px-4 text-center text-gray-500">No transactions found. Add one above!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $services->links() }}
    </div>

    @if($isModalOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-auto p-6">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h3 class="text-lg font-bold text-gray-900">{{ $service_id ? 'Edit Transaction' : 'Create New Transaction' }}</h3>
                <button wire:click="closeModal()" class="text-gray-400 hover:text-red-500 font-bold text-xl">&times;</button>
            </div>
            
            <form wire:submit.prevent="store">
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Transaction / Service Name:</label>
                    <input type="text" wire:model="name" class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-emerald-500 focus:outline-none" placeholder="e.g. Clearance Certificate">
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="flex justify-end space-x-2">
                    <button type="button" wire:click="closeModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded transition">Cancel</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded transition">Save</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>