<x-app-layout>

    <form action="{{ route('ask.store') }}" method="POST">
        @csrf

        <input class="mt-4 form-input" type="text" name="title" placeholder="تفاصيل الطلب">
        <select class="mt-4 form-select" name="cateprocedure_id">
            <option value="1">سير إجراء جنوب الباطنة</option>
            <option value="2">سير إجراء شمال الباطنة</option>
        </select>
        <button class="mt-4 btn btn-sm btn-outline-primary">تقديم الطلب</button>
    </form>

</x-app-layout>