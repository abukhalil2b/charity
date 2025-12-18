<form class="m-3 flex flex-col gap-2" action="{{ route('ask.decision') }}" method="post">
    @csrf

    <div class="mt-4">رأيك</div>
    <select class="form-select" name="decision" x-model="decision">
        <option value="agree">موافق</option>
        <option value="rejected">مرفوض</option>
        <option value="return">إعادة إلى</option>
    </select>

    <template x-if="decision == 'return' ">
        <select class="form-select" name="prev_stage_id">
            @foreach($prevStages as $key => $prevStage)
            <option value="{{ $prevStage->id }}">{{ $key + 1 }} - {{ $prevStage->procedure_title }}</option>
            @endforeach
        </select>
    </template>

    <div class="mt-4">
        كتابة تعليق
    </div>
    <textarea class="form-textarea" name="comment" cols="30" rows="10"></textarea>

    <button class="mt-4 btn btn-outline-primary">إرسال</button>

    <input type="hidden" name="ask_id" value="{{ $ask->id }}">
</form>