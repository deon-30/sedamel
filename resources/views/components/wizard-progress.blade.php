{{-- Komponen Wizard Progress Bar --}}
@props(['currentStep' => 1])

@php
    $steps = [
        ['num' => 1, 'label' => 'Tanggal & Sesi'],
        ['num' => 2, 'label' => 'Pilih Meja'],
        ['num' => 3, 'label' => 'Pre-order Menu'],
        ['num' => 4, 'label' => 'Review & Checkout'],
    ];
@endphp

<div class="flex items-center justify-center mb-10">
    @foreach ($steps as $i => $step)
        <div class="flex items-center">
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold
                    {{ $currentStep >= $step['num'] ? 'bg-orange-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                    @if($currentStep > $step['num'])
                        ✓
                    @else
                        {{ $step['num'] }}
                    @endif
                </div>
                <span class="text-xs mt-1 {{ $currentStep >= $step['num'] ? 'text-orange-600 font-medium' : 'text-gray-400' }}">
                    {{ $step['label'] }}
                </span>
            </div>
            @if($i < count($steps) - 1)
                <div class="w-16 md:w-24 h-0.5 mx-2 {{ $currentStep > $step['num'] ? 'bg-orange-600' : 'bg-gray-200' }}"></div>
            @endif
        </div>
    @endforeach
</div>
