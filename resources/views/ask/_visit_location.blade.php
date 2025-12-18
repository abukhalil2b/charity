<form class="m-3 flex flex-col gap-2" action="{{ route('ask.moderator_visit') }}" method="post">
    @csrf

    <div class="mt-4"> رفع ملف حسب الضرورة</div>
    <input class="form-input" type="file" name="file">

    <div class="mt-4">كتابة تعليق </div>
    <textarea class="form-textarea" name="comment" id="" cols="30" rows="10"></textarea>

    <button class="mt-4 btn btn-outline-primary">تمت الزيارة</button>

    <input type="hidden" name="ask_id" value="{{ $ask->id }}">
</form>