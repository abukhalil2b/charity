
<form class="m-3 flex flex-col gap-2" action="{{ route('ask.select_moderator') }}" method="post">
    @csrf

    <div>إختر المشرف</div>
    <select class="mt-4 form-select" name="moderator_id" id="">
        @foreach($moderators as $moderator)
        <option value="{{ $moderator->id }}">{{ $moderator->name }}</option>
        @endforeach
    </select>

    <div class="mt-4">
        كتابة تعليق 
    </div>

    <textarea class="form-textarea" name="comment" id="" cols="30" rows="10"></textarea>

    <button class="mt-4 btn btn-outline-primary">تعين المشرف</button>

    <input type="hidden" name="ask_id" value="{{ $ask->id }}">
</form>