<div class="max-w-5xl mx-auto my-8 p-6 bg-white border border-cyan-300 shadow-xl rounded-md text-cyan-900 font-sans">
    <div class="mb-6 border-b-4 pb-6 border-red-500">
             <div class="flex justify-between items-center absolute w-full pt-12">
                <img src="{{ asset('images/angono_logo.png') }}" alt="Angono Logo" class="ml-35 absolute w-23 h-23">
                <img src="{{ asset('images/Flag-philippines.webp') }}" alt="Flag of the Philippines" class="ml-180 absolute w-30 h-18 rounded-md">
             </div>   
                <div class="flex flex-col items-center pt-2 font-serif">
                <h1 class="text-lg font-bold tracking-wide   justify-center">Republic of the Philippines</h1>
                <h1 class="text-lg font-bold  tracking-wide   justify-center">Province of Rizal</h1>
                <h1 class="text-lg font-bold  tracking-wide   justify-center">Municipality of Angono</h1>
                </div>

            </div>
    <div class="flex justify-between text-xs font-mono mb-4 border-b pb-4 border-cyan-200">
        
        <div>
           
           <label class="font-bold">CONTROL NO.</label>
           <input type="text" value="{{ $control_no }}" readonly class="border-b border-gray-400 px-2 w-32 bg-transparent font-bold text-cyan-900 cursor-not-allowed focus:outline-none">
      </div>
        <div>
            <label class="font-bold">DATE:</label>
            <input type="date" wire:model="transaction_date" class="border-b font-black border-gray-400 focus:border-cyan-600 focus:outline-none px-2 bg-transparent">
        </div>

    </div>

    <div class="mb-6 bg-cyan-50 p-4 rounded border border-cyan-200">
        <label class="block text-sm font-bold text-cyan-900 uppercase mb-1">Tanggapan / Opisina (Department/Office):</label>
        <select wire:model="office_id" class="w-full md:w-1/3 p-2 border bg-white border-cyan-300 rounded focus:ring-2 focus:ring-cyan-500 focus:outline-none">
            <option value="">-- Pumili ng Tanggapan --</option>
            @foreach($offices as $office)
                <option value="{{ $office->id }}">{{ $office->name }}</option>
            @endforeach
        </select>
        @error('office_id') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
    </div>

    <div class="text-center my-6">
        <h2 class="text-lg font-extrabold text-cyan-800 tracking-wide uppercase">Tulungan Mo Kami Mas Mapabuti Ang Aming Mga Proseso At Serbisyo</h2>
        <p class="text-sm text-gray-600 mt-2 max-w-4xl mx-auto leading-relaxed text-justify">
            Ang <strong>Client Satisfaction Measurement (CSM)</strong> ay naglalayong masubaybayan ang karanasan ng taumbayan hinggil sa kanilang pakikitransaksyon sa mga tanggapan ng gobyerno. Makatutulong ang inyong kasagutan ukol sa inyong naging karanasan sa kakatapos lamang na transaksyon, upang mas mapabuti at lalong mapahusay ang aming serbisyo publiko. Ang personal na impormasyon na iyong ibabahagi ay mananatiling kumpidensyal.
        </p>
    </div>

    <form wire:submit.prevent="submit" class="space-y-6">
        
        <div class="p-4 border border-gray-200 rounded-md bg-gray-100 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-cyan-700">Uri ng Kliyente:</label>
                    <div class="flex gap-4">
                        @foreach(['Mamamayan', 'Negosyo', 'Gobyerno'] as $type)
                            <label class="inline-flex items-center text-sm">
                                <input type="radio" wire:model="client_type" value="{{ $type }}" class="w-4 h-4 text-cyan-600 border-cyan-300 focus:ring-cyan-500">
                                <span class="ml-2">{{ $type }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('client_type') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-1 text-cyan-700">Edad:</label>
                        <input type="number" wire:model="age" class="w-full p-1.5 border bg-white border-cyan-300 rounded focus:ring-1 focus:ring-cyan-500 text-sm">
                        @error('age') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold bg-white uppercase tracking-wider mb-1 text-cyan-700">Kasarian:</label>
                        <select wire:model="gender" class="w-full p-1.5 border bg-white border-cyan-300 rounded focus:ring-1 focus:ring-cyan-500 text-sm">
                            <option value="">Pumili...</option>
                            <option value="Lalaki">Lalaki</option>
                            <option value="Babae">Babae</option>
                        </select>
                        @error('gender') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="mb-4">
    <label class="block text-cyan-700 text-sm font-bold mb-2">
        Uri ng Transaksyon o Serbisyo (Transaction Type) <span class="text-cyan-500">*</span>
    </label>
    
    <select wire:model="transaction_type" class="shadow border rounded w-78 py-2 px-3 text-cyan-700 leading-tight focus:outline-none focus:ring-2 focus:ring-cyan-500 bg-white">
        <option value="">-- Pumili ng Transaksyon --</option>
        @foreach($services as $service)
          
            <option value="{{ $service->name }}">{{ $service->name }}</option>
        @endforeach
    </select>
    
    @error('transaction_type') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
</div>
        </div>

        <div class="p-4 border border-gray-200 rounded-md space-y-4">
            <p class="text-xs text-gray-500 italic"><strong>PANUTO:</strong> Piliin ang iyong sagot sa mga sumusunod na katanungan tungkol sa Citizen's Charter (CC).</p>
            
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-cyan-800">CC1. Alin sa mga sumusunod ang naglalarawan sa iyong kaalaman sa CC?</label>
                <div class="grid grid-cols-1 gap-1 pl-4 text-sm">
                    <label class="inline-flex items-start"><input type="radio" wire:model.live="cc1" value="1" class="mt-1 text-cyan-600"><span class="ml-2">1. Alam ko ang CC at nakita ko ito sa napuntahang opisina</span></label>
                    <label class="inline-flex items-start"><input type="radio" wire:model.live="cc1" value="2" class="mt-1 text-cyan-600"><span class="ml-2">2. Alam ko ang CC pero hindi ko ito nakita sa napuntahang opisina</span></label>
                    <label class="inline-flex items-start"><input type="radio" wire:model.live="cc1" value="3" class="mt-1 text-cyan-600"><span class="ml-2">3. Nalaman ko ang CC nang makita ko ito sa napuntahang opisina</span></label>
                    <label class="inline-flex items-start"><input type="radio" wire:model.live="cc1" value="4" class="mt-1 text-cyan-600"><span class="ml-2">4. Hindi ko alam kung ano ang CC at wala akong nakita sa napuntahang opisina</span></label>
                </div>
                @error('cc1') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 {{ $cc1 == 4 ? 'opacity-40 pointer-events-none' : '' }}">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-cyan-800">CC2. Kung alam ang CC, masasabi mo ba na ang CC nang napuntahang opisina ay...</label>
                    <div class="grid grid-cols-1 gap-1 pl-4 text-sm">
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc2" value="1" class="text-cyan-600"><span class="ml-2">1. Madaling makita</span></label>
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc2" value="2" class="text-cyan-600"><span class="ml-2">2. Medyo madaling makita</span></label>
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc2" value="3" class="text-cyan-600"><span class="ml-2">3. Mahirap makita</span></label>
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc2" value="4" class="text-cyan-600"><span class="ml-2">4. Hindi makita</span></label>
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc2" value="5" class="text-cyan-600"><span class="ml-2">5. Hindi angkop</span></label>
                    </div>
                    @error('cc2') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-cyan-800">CC3. Kung alam ang CC, gaano nakatulong ang CC sa transaksyon mo?</label>
                    <div class="grid grid-cols-1 gap-1 pl-4 text-sm">
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc3" value="1" class="text-cyan-600"><span class="ml-2">1. Sobrang nakatulong</span></label>
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc3" value="2" class="text-cyan-600"><span class="ml-2">2. Nakatulong naman</span></label>
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc3" value="3" class="text-cyan-600"><span class="ml-2">3. Hindi nakatulong</span></label>
                        <label class="inline-flex items-center"><input type="radio" wire:model="cc3" value="4" class="text-cyan-600"><span class="ml-2">4. Hindi angkop</span></label>
                    </div>
                    @error('cc3') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="space-y-2">
            <p class="text-xs text-gray-500 italic"><strong>PANUTO:</strong> Para sa Service Quality Dimension 0-8, piliin ang antas ng pagsang-ayon gamit ang bituin (1-5) o i-tsek ang N/A.</p>
            
            <div class="overflow-x-auto border border-cyan-700 rounded-lg shadow-sm bg-white">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-cyan-800 text-white font-bold uppercase text-xs">
                        <tr>
                            <th class="p-4 w-7/12">Mga Dimensyon ng Kalidad ng Serbisyo</th>
                            <th class="p-4 w-3/12 text-center">Antas ng Pagsang-ayon (Stars)</th>
                            <th class="p-4 w-2/12 text-center">Hindi Angkop</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cyan-700">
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
                            <tr class="hover:bg-cyan-50 transition duration-75 {{ $errors->has('sqd.'.$idx) ? 'bg-cyan-50/50' : '' }}">
                                <td class="p-4 text-cyan-800 font-medium leading-relaxed">{{ $statement }}</td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center space-x-1">
                                        @for($star = 1; $star <= 5; $star++)
                                            <button type="button" wire:click="$set('sqd.{{ $idx }}', {{ $star }})" class="focus:outline-none transform hover:scale-110 transition duration-100">
                                                <svg class="w-7 h-7 {{ ($sqd[$idx] ?? 0) >= $star && ($sqd[$idx] ?? 0) <= 5 ? 'text-amber-400 fill-current' : 'text-cyan-600' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" fill="none">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                                </svg>
                                            </button>
                                        @endfor
                                    </div>
                                    <div class="text-[10px] text-gray-400 mt-1 h-3">
                                        @if(($sqd[$idx] ?? 0) == 1) Lubos na di Sumasang-ayon
                                        @elseif(($sqd[$idx] ?? 0) == 2) Di Sumasang-ayon
                                        @elseif(($sqd[$idx] ?? 0) == 3) Walang Ikinikilingan
                                        @elseif(($sqd[$idx] ?? 0) == 4) Sumasang-ayon
                                        @elseif(($sqd[$idx] ?? 0) == 5) Lubos na Sumasang-ayon
                                        @endif
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <button type="button" wire:click="$set('sqd.{{ $idx }}', 6)" class="px-3 py-1.5 text-xs font-semibold rounded-md border transition duration-150 shadow-sm focus:outline-none {{ ($sqd[$idx] ?? 0) == 6 ? 'bg-cyan-600 text-white border-cyan-600' : 'bg-cyan-50 text-cyan-600 border-cyan-300 hover:bg-cyan-100' }}">N/A</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($errors->has('sqd.*'))
                <span class="text-red-500 text-xs font-bold block mt-2">⚠️ Mangyaring sagutan ang bawat aytem gamit ang mga bituin o N/A.</span>
            @endif
        </div>

        <div class="pt-4 border-t border-cyan-200">
            <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-cyan-700">Maaari pong gamitin ang bahaging ito para sa mga suhestiyon (opsyonal):</label>
            <textarea wire:model="suggestions" rows="3" class="w-full p-2.5 border border-cyan-600 rounded focus:ring-1 focus:ring-cyan-500 text-sm" placeholder="Isulat dito ang iyong komento..."></textarea>
        </div>

        <div class="text-center pt-2">
            <p class="text-xs font-bold text-cyan-700 mb-2">MARAMING SALAMAT PO!</p>
            <button type="submit" class="bg-cyan-600 hover:bg-cyan-800 text-white font-bold px-8 py-3 rounded-md shadow transition duration-150 w-full md:w-auto">
                Ipadala ang Sagot (Submit Survey)
            </button>
        </div>

        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('validation-failed', () => {
                    setTimeout(() => {
                     
                        const firstError = document.querySelector('.text-red-500');
                        if (firstError) {
                          
                            firstError.parentElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }, 100);
                });
            });
        </script>

    </form>
</div>