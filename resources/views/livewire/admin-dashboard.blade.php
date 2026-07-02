<div class="max-w-6xl mx-auto pb-10 mt-6">
    <h1 class="text-3xl font-black text-cyan-900 dark:text-cyan-400 mb-8">System Overview</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6 border border-cyan-100 dark:border-slate-700 flex items-center justify-between transition-colors">
            <div>
                <h3 class="text-gray-500 dark:text-slate-400 text-sm font-bold uppercase tracking-wider">Total Respondents</h3>
                <p class="text-4xl font-black text-cyan-900 dark:text-white mt-2">{{ number_format($totalSurveys) }}</p>
            </div>
            <div class="p-4 bg-cyan-100 dark:bg-slate-700 rounded-full text-cyan-600 dark:text-cyan-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6 border border-emerald-100 dark:border-slate-700 flex items-center justify-between transition-colors">
            <div>
                <h3 class="text-gray-500 dark:text-slate-400 text-sm font-bold uppercase tracking-wider">System-Wide CSM Grade</h3>
                <p class="text-4xl font-black text-emerald-600 dark:text-emerald-400 mt-2">
                    {{ number_format($overallGrade, 2) }} <span class="text-lg text-gray-400 dark:text-slate-500">/ 5.00</span>
                </p>
            </div>
            <div class="p-4 bg-emerald-100 dark:bg-emerald-900/30 rounded-full text-emerald-600 dark:text-emerald-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-cyan-100 dark:border-slate-700 p-6 mb-8 transition-colors">
        <h3 class="text-cyan-800 dark:text-cyan-300 font-bold mb-4 uppercase tracking-wide text-sm border-b dark:border-slate-700 pb-2">Survey Responses ({{ date('Y') }})</h3>
        <div class="relative h-72 w-full">
            <canvas id="csmLineChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-cyan-200 dark:border-slate-700 p-6 lg:col-span-2 transition-colors">
            <h3 class="text-cyan-800 dark:text-cyan-300 font-bold mb-4 uppercase tracking-wide text-sm border-b dark:border-slate-700 pb-2">Average Grade per Department</h3>
            <div class="relative h-80 w-full">
                <canvas id="departmentBarChart"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-cyan-200 dark:border-slate-700 flex flex-col h-[24.5rem] transition-colors">
            <div class="p-6 border-b border-cyan-100 dark:border-slate-700">
                <h3 class="text-cyan-800 dark:text-cyan-300 font-bold uppercase tracking-wide text-sm">Recent Feedback</h3>
            </div>
            
            <div class="p-0 overflow-y-auto flex-1">
                <ul class="divide-y divide-cyan-50 dark:divide-slate-700/50">
                    @forelse($recentFeedback as $feedback)
                        <li class="p-4 hover:bg-cyan-50/50 dark:hover:bg-slate-700/30 transition">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-100 dark:border-emerald-800 px-2 py-1 rounded">
                                    {{ $feedback->office ? $feedback->office->name : 'Unknown Dept' }}
                                </span>
                                <span class="text-xs text-gray-400 dark:text-slate-500">{{ $feedback->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700 dark:text-slate-300 leading-relaxed italic mt-2">
                                "{{ $feedback->suggestions }}"
                            </p>
                        </li>
                    @empty
                        <li class="p-8 text-center text-gray-400 dark:text-slate-500 text-sm">
                            No suggestions or feedback collected yet.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

    </div>

    <div>
        <h3 class="text-xl font-bold text-cyan-900 dark:text-cyan-400 mb-4 border-b border-cyan-200 dark:border-slate-700 pb-2">Department Performance Ratings</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($offices as $office)
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 border-t-4 border-t-cyan-500 flex flex-col justify-between p-6 transition-transform hover:-translate-y-1 hover:shadow-md group">
                    
                    <div class="mb-4">
                        <h4 class="text-lg font-bold text-cyan-900 dark:text-slate-100 mb-1 truncate">{{ $office->name }}</h4>
                        <p class="text-sm text-gray-500 dark:text-slate-400 font-medium">{{ $office->total_surveys }} Respondent(s)</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-gray-600 dark:text-slate-300">Average Score</span>
                            <span class="text-2xl font-black {{ $office->average_grade >= 4 ? 'text-emerald-500' : ($office->average_grade >= 3 ? 'text-yellow-500' : 'text-red-500') }}">
                                {{ $office->average_grade > 0 ? number_format($office->average_grade, 2) : 'N/A' }}
                            </span>
                        </div>
                        
                        @if($office->average_grade > 0)
                            <div class="flex space-x-1">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= round($office->average_grade))
                                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    @else
                                        <svg class="w-5 h-5 text-gray-200 dark:text-slate-600 group-hover:text-amber-100 dark:group-hover:text-slate-500 transition-colors" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    @endif
                                @endfor
                            </div>
                        @else
                            <div class="text-sm italic text-gray-400 dark:text-slate-500">Waiting for responses...</div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-slate-800 p-8 rounded-xl shadow border border-gray-200 dark:border-slate-700 text-center">
                    <p class="text-gray-500 dark:text-slate-400">No departments setup yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            
            const lineDataPoints = @json($chartData);
            
   
            const deptNames = @json($departmentNames);
            const deptGrades = @json($departmentGrades);
            
            const isDarkMode = document.documentElement.classList.contains('dark');
            const textColor = isDarkMode ? '#cbd5e1' : '#475569';
            const gridColor = isDarkMode ? '#334155' : '#e2e8f0';

            new Chart(document.getElementById('csmLineChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Total Surveys Collected',
                        data: lineDataPoints,
                        borderColor: '#06b6d4',
                        backgroundColor: 'rgba(6, 182, 212, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#06b6d4',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0, color: textColor }, grid: { color: gridColor } },
                        x: { grid: { display: false }, ticks: { color: textColor } }
                    }
                }
            });

          
            const colorPalette = [
                '#06b6d4', '#3b82f6', '#8b5cf6', '#ec4899', '#f43f5e', 
                '#f97316', '#eab308', '#84cc16', '#22c55e', '#14b8a6'
            ];

            new Chart(document.getElementById('departmentBarChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: deptNames,
                    datasets: [{
                        label: 'Overall Average (Out of 5)',
                        data: deptGrades,
                      
                        backgroundColor: colorPalette,
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                      
                        legend: { display: false } 
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            max: 5, // Lock max value to 5.00
                            ticks: { stepSize: 1, color: textColor },
                            grid: { color: gridColor }
                        },
                        x: { 
                            grid: { display: false }, 
                            ticks: { color: textColor } 
                        }
                    }
                }
            });
        });
    </script>
</div>