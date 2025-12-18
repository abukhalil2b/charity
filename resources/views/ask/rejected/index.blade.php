<x-app-layout>

    @foreach($asks as $ask)

    <div class="mt-1 panel">
        <div class="text-xl">{{ $ask->title }}</div>

        <a class="mt-5 btn btn-sm btn-outline-secondary" href="{{ route('admin.ask.rejected_activate',$ask->id) }}">
            إعادة
        </a>
    </div>

    @endforeach

</x-app-layout>