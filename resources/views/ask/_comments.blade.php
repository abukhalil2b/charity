
@foreach($comments as $comment)
<div class="mt-1 p-3 border rounded">
    <div> {{ $comment->content }} </div>
    <div class="text-gray-400 text-xs"> {{ $comment->name }} </div>
</div>
@endforeach