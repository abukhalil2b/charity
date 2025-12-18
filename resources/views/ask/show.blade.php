<x-app-layout>

    <div class="flex gap-3">
        <div>بيانات المسجد: <span class="text-red-600">{{ $ask->masjed_name }}</span></div>
        <div>بيانات الطلب: <span class="text-red-600">{{ $ask->title }}</span></div>
        <div>حالة الطلب: <span class="text-red-600">{{ __($ask->status) }}</span></div>
    </div>

    <div class="">
        @include('ask._stages')
    </div>

    <div class="py-6 text-[16px]">
        @include('ask._comments')
    </div>


    @if( $loggedUser->id == $currentStage->assign_id )
    <div>

        <h3>
            {{ $currentStage->title }}
        </h3>

        <!-- Select Moderator -->
        @if($currentStage->job == 'select moderator')
        <div class="w-full bg-green-50">
            @include('ask._select_moderator')
        </div>
        @endif

        <!-- visit location -->
        @if($currentStage->job == 'visit location')
        <div class="w-full bg-green-50">
            @include('ask._visit_location')
        </div>
        @endif

        <!-- Decision -->
        @if($currentStage->job == 'decision')
        <div class="w-full bg-green-50" x-data="{decision:'agree'}">

            @include('ask._decision')

        </div>
        @endif

        @if($currentStage->job == 'decision on shifting')
        <div class="w-full bg-green-50">

            @include('ask._shifting')

        </div>
        @endif

    </div>
    @endif


</x-app-layout>