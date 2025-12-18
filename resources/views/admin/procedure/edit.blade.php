<x-app-layout>
    <x-slot name="header">
        {{ $procedureUser->ability }}
    </x-slot>

    <div class="p-3">

        <form action="{{ route('admin.procedure_users.update',$procedureUser->id) }}" method="POST">
            @csrf

            <select class="mt-5" name="job">
                <option value="select moderator">اختيار المشرف</option>
                <option value="upload files">رفع الملفات</option>
                <option value="decision">اتخاذ قرار</option>
                <option value="decide on shifting">قرار التحويل إلى اللجنة</option>
            </select>

            <button class="mt-5">تحديث</button>
        </form>

    </div>

</x-app-layout>