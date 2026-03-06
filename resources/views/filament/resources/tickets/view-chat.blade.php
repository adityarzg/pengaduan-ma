<div class="chat-wrapper bg-[#F4F7F9] p-6 rounded-3xl space-y-8">
    @php
        $replies = \App\Models\Reply::with('user')->where('ticket_id', $getRecord()->id)->oldest()->get();
    @endphp

    <!-- Original Issue (Requester) -->
    <div class="flex items-start gap-3">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-red-400 border-2 border-white shadow-sm flex items-center justify-center overflow-hidden">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($getRecord()->requester_name) }}&background=FF80AB&color=fff" alt="Avatar">
            </div>
        </div>
        <div class="flex flex-col">
            <span class="text-[13px] font-bold text-[#5B7DB1] mb-1 pl-1">{{ $getRecord()->requester_name }}</span>
            <div class="space-y-1">
                <div class="bg-[#D1E4FF] text-[#2C3E50] px-4 py-2.5 rounded-[18px] rounded-tl-none shadow-sm max-w-[450px]">
                    <p class="text-[14px] font-bold mb-1">{{ $getRecord()->subject }}</p>
                    <p class="text-[14px] leading-relaxed">{{ $getRecord()->description }}</p>
                </div>
            </div>
            <span class="text-[11px] text-gray-400 mt-1 pl-1 italic">{{ $getRecord()->created_at->format('g:i A') }}</span>
        </div>
    </div>

    @foreach($replies as $reply)
        @if($reply->is_staff_reply)
            <!-- Admin Reply (Right) -->
            <div class="flex items-start justify-end gap-3 mb-6">
                <div class="flex flex-col items-end">
                    <div class="flex items-center gap-2 mb-1 pr-1">
                        @if($reply->is_internal)
                            <span class="px-1.5 py-0.5 bg-amber-100 text-[9px] font-bold text-amber-700 rounded border border-amber-200 uppercase tracking-tighter shadow-sm">Internal Note</span>
                        @endif
                        <span class="text-[13px] font-medium text-gray-500">{{ $reply->user ? $reply->user->name : 'Administrator' }} (Me)</span>
                    </div>
                    
                    <div class="relative {{ $reply->is_internal ? 'bg-amber-50 border-amber-200' : 'bg-white border-transparent' }} text-[#2C3E50] px-5 py-4 rounded-[22px] rounded-tr-none shadow-[0_10px_25px_-5px_rgba(0,0,0,0.05)] border max-w-[500px]">
                        <p class="text-[14.5px] leading-relaxed pr-6">{{ $reply->message }}</p>
                        @if(!$reply->is_internal)
                        <div class="absolute bottom-3 right-4">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7m-5 10l4-4" />
                            </svg>
                        </div>
                        @endif
                    </div>
                    <span class="text-[11px] text-gray-400 mt-1 pr-1 italic">{{ $reply->created_at->format('g:i A') }}</span>
                </div>
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-400 to-red-500 border-2 border-white shadow-sm flex items-center justify-center overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($reply->user ? $reply->user->name : 'Admin') }}&background=FF5722&color=fff" alt="Avatar">
                    </div>
                </div>
            </div>
        @else
            <!-- Requester Subsequent Reply (Left) -->
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-red-400 border-2 border-white shadow-sm flex items-center justify-center overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($getRecord()->requester_name) }}&background=FF80AB&color=fff" alt="Avatar">
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="text-[13px] font-bold text-[#5B7DB1] mb-1 pl-1">{{ $getRecord()->requester_name }}</span>
                    <div class="bg-[#D1E4FF] text-[#2C3E50] px-5 py-3 rounded-[22px] rounded-tl-none shadow-sm max-w-[450px]">
                        <p class="text-[14px] leading-relaxed">{{ $reply->message }}</p>
                    </div>
                    <span class="text-[11px] text-gray-400 mt-1 pl-1 italic">{{ $reply->created_at->format('g:i A') }}</span>
                </div>
            </div>
        @endif
    @endforeach
</div>

<style>
    .chat-wrapper {
        font-family: 'Inter', sans-serif;
    }
</style>
