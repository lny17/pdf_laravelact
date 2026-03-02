<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
            Monthly Transaction Report
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('reports.generate') }}">
                    @csrf
                    <div class="mb-4">
                        <label>Select Year</label>
                        <select name="year" class="w-full rounded border-gray-300">
                            @foreach($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label>Select Month</label>
                        <select name="month" class="w-full rounded border-gray-300">
                            @for($m=1;$m<=12;$m++)
                                <option value="{{ $m }}">{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                            @endfor
                        </select>
                    </div>
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
