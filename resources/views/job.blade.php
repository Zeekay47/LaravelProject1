<x-layout>
    <x-slot:heading>
        Job
    </x-slot:heading>
    <ul>
        <li><strong>{{ $job['title'] }}:</strong></li>
        <li>Salary: {{ $job['salary'] }}</li>
    </ul>
    
</x-layout>