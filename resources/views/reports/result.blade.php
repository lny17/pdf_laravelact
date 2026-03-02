<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white">
            Monthly Transaction Report ({{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }})
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 p-6 shadow-sm sm:rounded-lg">
                @if(count($reportData) === 0)
                    <p class="text-white">No transactions found for this month.</p>
                @else
                    <!-- Upper right PDF button -->
                    <div class="flex justify-end mb-4">
                        <form method="POST" action="{{ route('reports.downloadPdf') }}">
                            @csrf
                            <input type="hidden" name="year" value="{{ $year }}">
                            <input type="hidden" name="month" value="{{ $month }}">
                            <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Download PDF
                            </button>
                        </form>
                    </div>

                    <table class="w-full border-collapse border border-gray-700 text-white">
                        <thead>
                            <tr class="bg-gray-800">
                                <th class="border px-4 py-2 text-left">Client Name</th>
                                <th class="border px-4 py-2 text-left">Account No.</th>
                                <th class="border px-4 py-2 text-right">Disbursement</th>
                                <th class="border px-4 py-2 text-right">Payments</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reportData as $row)
                                <tr class="border-b border-gray-700">
                                    <td class="border px-4 py-2">{{ $row['client_name'] }}</td>
                                    <td class="border px-4 py-2">{{ $row['account_no'] }}</td>
                                    <td class="border px-4 py-2 text-right">{{ number_format($row['disbursement'],2) }}</td>
                                    <td class="border px-4 py-2 text-right">{{ number_format($row['payments'],2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="font-bold bg-gray-800">
                                <td class="border px-4 py-2 text-center" colspan="2">Total</td>
                                <td class="border px-4 py-2 text-right">{{ number_format($totalDisbursement,2) }}</td>
                                <td class="border px-4 py-2 text-right">{{ number_format($totalPayments,2) }}</td>
                            </tr>
                        </tbody>
                    </table>

                @endif

                <a href="{{ route('reports.index') }}" class="mt-4 inline-block text-indigo-400 hover:underline">
                    ← Back to Reports
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
