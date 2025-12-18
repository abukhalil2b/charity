<form class="m-3 flex flex-col gap-2" action="{{ route('ask.decision') }}" method="post" x-data="{decision:'agree'}">
    @csrf

    <div class="mt-4">هل يحال إلى اللجنة</div>
    <select class="form-select" name="decision" id="" x-model="decision">
        <option value="shfit">نعم</option>
        <option value="no">لا</option>
        <option value="return">إعادة</option>
    </select>

    <template x-if="decision == 'return' ">
        <select class="form-select" name="prev_stage_id">
            @foreach($prevStages as $key => $prevStage)
            <option value="{{ $prevStage->id }}">{{ $key + 2 }} - {{ $prevStage->procedure_title }}</option>
            @endforeach
        </select>
    </template>

    <div class="mt-4"> كتابة تعليق</div>
    <textarea class="mt-4 form-textarea" name="comment" id="" cols="30" rows="10"></textarea>

    <button class="mt-4 btn btn-outline-primary">موافق</button>
    <input type="hidden" name="ask_id" value="{{ $ask->id }}">
</form>