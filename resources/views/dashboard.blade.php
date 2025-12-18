<x-app-layout>

    <div class="grid gap-1">
        @foreach($cateprocedures as $cateprocedure)
        <a href="{{ route('admin.procedure.index',$cateprocedure->id) }}" class="panel">
            {{ $cateprocedure->title }}
        </a>
        @endforeach
    </div>

</x-app-layout>