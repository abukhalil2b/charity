<x-app-layout>

    <div class="p-6">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('ask.create') }}">
            طلب جديد
        </a>
    </div>
    
    @foreach($asks as $ask)

    <div class="mt-1 panel">
        <div class="text-xl">{{ $ask->title }}</div>

        <a class="mt-5 btn btn-sm btn-outline-secondary" href="{{ route('ask.show',$ask->id) }}">
            مشاهدة
        </a>
    </div>

    @endforeach

</x-app-layout>