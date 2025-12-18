<x-app-layout>

    <h2 class="text-center">
        {{ $cateprocedure->title }}
    </h2>

    @foreach($procedures as $key => $procedure)

    <div class="mt-1 panel {{ $procedure->active ? 'bg-white' : 'bg-gray-200 text-gray-400 opacity-80' }}">

        <div class="flex justify-center items-center w-8 h-8 rounded border font-bold">
            {{ $key + 1 }}
        </div>

        <div class="mt-6 text-xl">
            <span class="text-red-800">
                المرحلة:
            </span>
            {{ $procedure->title }}
        </div>

        @if($procedure->assign_id)
        <div class="mt-6">
            <span class="text-red-800">
                الموظف المعين:
            </span>
            {{ $procedure->user_name }}
        </div>
        @endif

        <div class="mt-6">
            <span class="text-red-800">
                الإجراء:
            </span>
            {{ __($procedure->job) }}
        </div>

        <a class="mt-6 btn btn-sm btn-outline-success" href="{{ route('admin.procedure.show',$procedure->id) }}">
            التفاصيل
        </a>
    </div>

    @endforeach


</x-app-layout>