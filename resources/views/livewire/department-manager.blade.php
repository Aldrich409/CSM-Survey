<div class="max-w-6xl mx-auto my-10 p-6 bg-white shadow-md rounded-lg dark:bg-gray-800 dark:text-gray-100">
    
    @if(!$viewingOffice)
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-cyan-800 mb-4 md:mb-0  dark:text-cyan-400">Department / Office Management</h2>
            
            <div class="flex items-center space-x-4 dark:text-slate-100 -50">
                <div class="flex items-center space-x-2">
                    <label class="text-sm font-bold text-cyan-700 dark:text-slate-100">Show rows:</label>
                    <select wire:model.live="perPage" class="border border-cyan-300 bg-white text-cyan-900 rounded p-1.5 focus:ring-2 focus:ring-cyan-500 font-bold dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 ">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
                <button wire:click="create()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded shadow">
                    + Add New Department
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-4 rounded shadow-sm">
                <p>{{ session('message') }}</p>
            </div>
        @endif

        <div class="overflow-x-auto bg-white rounded shadow border border-gray-200 dark:bg-gray-700 dark:text-gray-100 ">
            <table class="min-w-full text-left border-collapse dark:text-gray-100 ">
                <thead class="bg-cyan-800 text-white dark:text-gray-100 ">
                    <tr class="dark:text-gray-100">
                        <th class="py-3 px-4 uppercase font-semibold text-sm w-16">ID</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm">Department Name</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-center">Total Surveys</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-center">Total Grade</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-200 dark:text-gray-100">
                    @forelse($offices as $office)
                    <tr class="hover:bg-gray-50 dark:bg-gray-900 dark:hover:bg-gray-600 dark:text-gray-100">
                        <td class="py-3 px-4">{{ $office->id }}</td>
                        <td class="py-3 px-4 font-medium">{{ $office->name }}</td>
                        <td class="py-3 px-4 text-center font-bold text-gray-600 dark:text-gray-100 ">{{ $office->total_surveys }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-800 font-bold rounded-full text-xs">
                                {{ number_format($office->average_grade, 2) }} / 5.00
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center space-x-1 dark:text-gray-100">
                            <button wire:click="viewDepartment({{ $office->id }})" class="bg-cyan-600 hover:bg-cyan-800 text-white font-bold py-1 px-3 rounded text-sm transition">View</button>
                            <button wire:click="edit({{ $office->id }})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm transition">Edit</button>
                            <button wire:click="delete({{ $office->id }})" wire:confirm="Delete this department?" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-sm transition">Delete</button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-4 px-4 text-center text-gray-500 dark:text-gray-100">No departments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $offices->links() }}
        </div>

    @else
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b pb-4">
            <div>
                <button wire:click="backToDepartments()" class="text-gray-500 hover:text-cyan-700 font-bold text-sm mb-2 flex items-center transition">
                    &larr; Back to Departments
                </button>
                <h2 class="text-2xl font-bold text-cyan-800">{{ $viewingOffice->name }} - Survey Responses</h2>
            </div>
            
            <div class="flex items-center space-x-6 mt-4 md:mt-0">
                <div class="flex items-center space-x-2">
                    <label class="text-sm font-bold text-cyan-700">Show rows:</label>
                    <select wire:model.live="perPage" class="border border-cyan-300 bg-white text-cyan-900 rounded p-1.5 focus:ring-2 focus:ring-cyan-500 font-bold">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
                
                <div class="text-right">
                    <p class="text-sm text-gray-500">Total Surveys</p>
                    <p class="text-xl font-black text-cyan-900">{{ $departmentResponses->total() }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto bg-white rounded shadow border border-gray-200">
            <table class="min-w-full text-left border-collapse">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-3 px-4 uppercase font-semibold text-xs border-b">Date</th>
                        <th class="py-3 px-4 uppercase font-semibold text-xs border-b">Control No.</th>
                        <th class="py-3 px-4 uppercase font-semibold text-xs border-b">Client Type</th>
                        <th class="py-3 px-4 uppercase font-semibold text-xs border-b">Transaction</th>
                        <th class="py-3 px-4 uppercase font-semibold text-xs border-b text-center">Avg Score</th>
                        <th class="py-3 px-4 uppercase font-semibold text-xs border-b text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y divide-gray-100">
                    @forelse($departmentResponses as $response)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm">{{ \Carbon\Carbon::parse($response->transaction_date)->format('M d, Y') }}</td>
                        <td class="py-3 px-4 font-mono text-sm font-bold text-cyan-700">{{ $response->control_no }}</td>
                        <td class="py-3 px-4 text-sm">{{ $response->client_type }}</td>
                        <td class="py-3 px-4 text-sm truncate max-w-[200px]">{{ $response->transaction_type }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($response->average_score > 0)
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-800 font-bold rounded-full text-xs">
                                    {{ number_format($response->average_score, 2) }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">N/A</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <button wire:click="viewForm({{ $response->id }})" class="bg-gray-800 hover:bg-gray-600 text-white font-bold py-1 px-3 rounded text-sm transition">
                                View Form
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="py-8 px-4 text-center text-gray-500">No surveys have been submitted for this department yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $departmentResponses->links() }}
        </div>
    @endif


    @if($isModalOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-auto p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">{{ $department_id ? 'Edit Department' : 'Create New Department' }}</h3>
                <button wire:click="closeModal()" class="text-gray-500 hover:text-red-500 font-bold text-xl">&times;</button>
            </div>
            <form wire:submit.prevent="store">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department Name:</label>
                    <input type="text" wire:model="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end pt-4 border-t space-x-2">
                    <button type="button" wire:click="closeModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition">Cancel</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded shadow transition">Save</button>
                </div>
            </form>
        </div>
    </div>
    @endif


    @if($viewingResponse)
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-70 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[95vh] overflow-y-auto relative border-t-8 border-cyan-500">
            
            <div class="sticky top-0 right-0 w-full flex justify-end p-4 z-50 pointer-events-auto">
                <button wire:click="closeForm()" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-6 rounded shadow-lg border-2 border-white transition-transform hover:scale-105">
                    X Close Form
                </button>
            </div>

            <div class="p-8 font-sans text-cyan-900 pointer-events-none -mt-16 opacity-95 bg-white">
                
                <div class="mb-6 border-b-4 pb-6 border-cyan-400 relative">
                    <div class="flex justify-between items-center absolute w-full pt-6">
                        <img src="{{ asset('images/angono_logo.png') }}" alt="Angono Logo" class="ml-10 absolute w-20 h-20">
                        <img src="{{ asset('images/Flag-philippines.webp') }}" alt="Flag of the Philippines" class="mr-10 absolute w-24 h-14 rounded-md right-0">
                    </div>   
                    <div class="flex flex-col items-center pt-2 font-serif">
                        <h1 class="text-lg font-bold tracking-wide">Republic of the Philippines</h1>
                        <h1 class="text-lg font-bold tracking-wide">Province of Rizal</h1>
                        <h1 class="text-lg font-bold tracking-wide">Municipality of Angono</h1>
                    </div>
                </div>

                <div class="flex justify-between text-xs font-mono mb-4 border-b pb-4 border-cyan-200">
                    <div>
                       <label class="font-bold">CONTROL NO.</label>
                       <input type="text" value="{{ $viewingResponse->control_no }}" class="border-b border-cyan-400 px-2 w-32 bg-transparent font-bold text-cyan-900 focus:outline-none">
                  </div>
                    <div>
                        <label class="font-bold">DATE:</label>
                        <input type="text" value="{{ \Carbon\Carbon::parse($viewingResponse->transaction_date)->format('m/d/Y') }}" class="border-b border-cyan-400 focus:outline-none px-2 bg-transparent font-bold text-cyan-900">
                    </div>
                </div>

                <div class="mb-6 bg-cyan-50 p-4 rounded border border-cyan-200">
                    <label class="block text-sm font-bold text-cyan-900 uppercase mb-1">Tanggapan / Opisina (Department/Office):</label>
                    <input type="text" value="{{ $viewingOffice->name }}" class="w-full md:w-1/3 p-2 border border-cyan-300 rounded font-bold bg-white text-cyan-900 shadow-sm">
                </div>

                <div class="text-center my-6">
                    <h2 class="text-lg font-extrabold text-cyan-800 tracking-wide uppercase">Tulungan Mo Kami Mas Mapabuti Ang Aming Mga Proseso At Serbisyo</h2>
                </div>

                <div class="p-4 border border-gray-200 rounded-md bg-gray-100 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-cyan-700">Uri ng Kliyente:</label>
                            <div class="flex gap-4">
                                @foreach(['Mamamayan', 'Negosyo', 'Gobyerno'] as $type)
                                    <label class="inline-flex items-center text-sm text-gray-700">
                                        <input type="radio" {{ $viewingResponse->client_type == $type ? 'checked' : '' }} class="w-4 h-4 text-cyan-600 border-cyan-300 focus:ring-cyan-500">
                                        <span class="ml-2 font-bold">{{ $type }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider mb-1 text-cyan-700">Edad:</label>
                                <input type="number" value="{{ $viewingResponse->age }}" class="w-full p-1.5 border border-cyan-300 rounded bg-white text-sm font-bold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider mb-1 text-cyan-700">Kasarian:</label>
                                <input type="text" value="{{ $viewingResponse->gender }}" class="w-full p-1.5 border border-cyan-300 rounded bg-white text-sm font-bold">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-cyan-700 text-sm font-bold mb-2">Uri ng Transaksyon o Serbisyo (Transaction Type)</label>
                        <input type="text" value="{{ $viewingResponse->transaction_type }}" class="shadow border border-cyan-300 rounded py-2 px-3 text-cyan-900 bg-white w-full font-bold">
                    </div>
                </div>

                <div class="p-4 border border-gray-200 rounded-md space-y-4">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-cyan-800">CC1. Alin sa mga sumusunod ang naglalarawan sa iyong kaalaman sa CC?</label>
                        <div class="grid grid-cols-1 gap-1 pl-4 text-sm text-gray-700">
                            <label class="inline-flex items-start"><input type="radio" {{ $viewingResponse->cc1 == 1 ? 'checked' : '' }} class="mt-1 text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc1 == 1 ? 'font-bold text-cyan-900' : '' }}">1. Alam ko ang CC at nakita ko ito sa napuntahang opisina</span></label>
                            <label class="inline-flex items-start"><input type="radio" {{ $viewingResponse->cc1 == 2 ? 'checked' : '' }} class="mt-1 text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc1 == 2 ? 'font-bold text-cyan-900' : '' }}">2. Alam ko ang CC pero hindi ko ito nakita sa napuntahang opisina</span></label>
                            <label class="inline-flex items-start"><input type="radio" {{ $viewingResponse->cc1 == 3 ? 'checked' : '' }} class="mt-1 text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc1 == 3 ? 'font-bold text-cyan-900' : '' }}">3. Nalaman ko ang CC nang makita ko ito sa napuntahang opisina</span></label>
                            <label class="inline-flex items-start"><input type="radio" {{ $viewingResponse->cc1 == 4 ? 'checked' : '' }} class="mt-1 text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc1 == 4 ? 'font-bold text-cyan-900' : '' }}">4. Hindi ko alam kung ano ang CC at wala akong nakita sa napuntahang opisina</span></label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 {{ $viewingResponse->cc1 == 4 ? 'opacity-40' : '' }}">
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-cyan-800">CC2. Kung alam ang CC, masasabi mo ba na ang CC nang napuntahang opisina ay...</label>
                            <div class="grid grid-cols-1 gap-1 pl-4 text-sm text-gray-700">
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc2 == 1 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc2 == 1 ? 'font-bold text-cyan-900' : '' }}">1. Madaling makita</span></label>
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc2 == 2 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc2 == 2 ? 'font-bold text-cyan-900' : '' }}">2. Medyo madaling makita</span></label>
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc2 == 3 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc2 == 3 ? 'font-bold text-cyan-900' : '' }}">3. Mahirap makita</span></label>
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc2 == 4 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc2 == 4 ? 'font-bold text-cyan-900' : '' }}">4. Hindi makita</span></label>
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc2 == 5 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc2 == 5 ? 'font-bold text-cyan-900' : '' }}">5. Hindi angkop</span></label>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-cyan-800">CC3. Kung alam ang CC, gaano nakatulong ang CC sa transaksyon mo?</label>
                            <div class="grid grid-cols-1 gap-1 pl-4 text-sm text-gray-700">
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc3 == 1 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc3 == 1 ? 'font-bold text-cyan-900' : '' }}">1. Sobrang nakatulong</span></label>
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc3 == 2 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc3 == 2 ? 'font-bold text-cyan-900' : '' }}">2. Nakatulong naman</span></label>
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc3 == 3 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc3 == 3 ? 'font-bold text-cyan-900' : '' }}">3. Hindi nakatulong</span></label>
                                <label class="inline-flex items-center"><input type="radio" {{ $viewingResponse->cc3 == 4 ? 'checked' : '' }} class="text-cyan-600"><span class="ml-2 {{ $viewingResponse->cc3 == 4 ? 'font-bold text-cyan-900' : '' }}">4. Hindi angkop</span></label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 mt-4">
                    <div class="overflow-x-auto border border-cyan-300 rounded-lg shadow-sm bg-white">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="bg-cyan-800 text-white font-bold uppercase text-xs">
                                <tr>
                                    <th class="p-4 w-7/12">Mga Dimensyon ng Kalidad ng Serbisyo</th>
                                    <th class="p-4 w-3/12 text-center">Antas ng Pagsang-ayon (Stars)</th>
                                    <th class="p-4 w-2/12 text-center">Hindi Angkop</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-cyan-200 text-cyan-900">
                                @php
                                    $sqds = [
                                        0 => 'SQD0. Nasiyahan ako sa serbisyo na aking natanggap sa napuntahan na tanggapan',
                                        1 => 'SQD1. Makatwiran ang oras na aking ginugol para sa proseso ng aking transaksyon',
                                        2 => 'SQD2. Ang opisina ay sumusunod sa mga kinakailangang dokumento at mga hakbang batay sa impormasyong ibinigay',
                                        3 => 'SQD3. Ang mga hakbang sa pagproseso, kasama na ang pagbabayad ay madali at simple lamang',
                                        4 => 'SQD4. Mabilis at madali akong nakahanap ng impormasyon tungkol sa aking transaksyon mula sa opisina o sa website nito',
                                        5 => 'SQD5. Nagbayad ako ng makatwiran halaga para sa aking transaksyon. (Kung libre, piliin ang HINDI ANGKOP)',
                                        6 => 'SQD6. Pakiramdam ko ay patas ang opisina sa lahat, o "walang palakasan", sa aking transaksyon',
                                        7 => 'SQD7. Magalang akong trinato ng mga tauhan, at alam ko na sila ay handang tumulong sa akin',
                                        8 => 'SQD8. Nakuha ko ang kinakailangan ko mula sa tanggapan ng gobyerno, kung tinanggihan man ito ay sapat na ipinaliwanag sa akin'
                                    ];
                                @endphp

                                @foreach($sqds as $idx => $statement)
                                    <tr class="hover:bg-cyan-50">
                                        <td class="p-4 font-medium leading-relaxed">{{ $statement }}</td>
                                        <td class="p-4 text-center">
                                            <div class="flex items-center justify-center space-x-1">
                                                @for($star = 1; $star <= 5; $star++)
                                                    <svg class="w-7 h-7 {{ ($viewingResponse->{"sqd{$idx}"} ?? 0) >= $star && ($viewingResponse->{"sqd{$idx}"} ?? 0) <= 5 ? 'text-amber-400 fill-current' : 'text-gray-200' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" fill="none">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                                    </svg>
                                                @endfor
                                            </div>
                                        </td>
                                        <td class="p-4 text-center">
                                            <div class="px-3 py-1.5 text-xs font-bold rounded-md border inline-block {{ ($viewingResponse->{"sqd{$idx}"} ?? 0) == 6 ? 'bg-cyan-600 text-white border-cyan-600' : 'bg-cyan-50 text-cyan-600 border-cyan-300' }}">N/A</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="pt-6 mt-4 border-t border-cyan-200">
                    <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-cyan-700">Maaari pong gamitin ang bahaging ito para sa mga suhestiyon (opsyonal):</label>
                    <textarea rows="3" class="w-full p-2.5 border border-cyan-300 rounded bg-white text-sm font-bold text-gray-800">{{ $viewingResponse->suggestions }}</textarea>
                </div>
                
            </div>
        </div>
    </div>
    @endif
</div>