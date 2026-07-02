
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-xl p-8 border border-gray-200">
        
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black text-cyan-900 tracking-wider">CSM<span class="text-cyan-500">ADMIN</span></h2>
            <p class="text-sm text-gray-500 mt-2">Sign in to manage the CSM System</p>
        </div>

        <form wire:submit.prevent="authenticate" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                <input type="email" wire:model="email" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-cyan-500 focus:outline-none" required autofocus>
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <input type="password" wire:model="password" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-cyan-500 focus:outline-none" required>
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-cyan-700 hover:bg-cyan-800 focus:outline-none transition">
                Sign In
            </button>
        </form>

    </div>
</div>