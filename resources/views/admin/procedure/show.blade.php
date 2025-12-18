<x-app-layout>

    <div class="p-3 text-xl">

        <h3>{{ $procedure->title }}</h3>

        @if($procedure->active)
        <div></div>
        @else
        <h3 class="text-red-800">المرحلة معطلة</h3>
        @endif

        <a class="mt-5 btn btn-sm btn-outline-primary" href="{{ route('admin.procedure.toggle',$procedure->id) }}">تعطيل وتفعيل هذا الإجراء</a>

    </div>

</x-app-layout>