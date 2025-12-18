@foreach($stages as $key => $stage)

@php
$cssClass = 'bg-white border-black';

if ($stage->status == 'waiting') {
$cssClass = 'bg-orange-100 border-orange-600 text-orange-600';
}

if ($stage->status == 'replied' || $stage->status == 'done') {
$cssClass = 'bg-green-100 border-green-600 text-green-600';
}

if($stage->status == 'going') {
$cssClass = 'bg-blue-100 border-blue-600 text-blue-600';
}

@endphp

<div class="mt-1 p-1 border rounded {{ $cssClass  }} w-full">

    <div class="flex items-center gap-1">
        <div class="flex justify-center items-center w-8 h-8 rounded-full border border-black text-black font-bold">
            {{ $key + 1 }}
        </div>
        <div> {{ $stage->procedure_title }} </div>
    </div>

    <div class="mt-5 text-xs text-red-700">
        {{ $stage->user_name }}
    </div>

    @if($stage->job != 'ask')
    <div class="mt-5 text-[10px] flex justify-between text-blue-700">
        <div> تاريخ إستلام الطلب: {{ substr($stage->seen_at,0,10) }}</div>
        <div> تاريخ إنهاء الطلب: {{ substr($stage->done_at,0,10) }}</div>
    </div>
    @endif

</div>
@endforeach