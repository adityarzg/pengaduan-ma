<x-filament-widgets::widget>
    @php
        $gradients = [
            'primary' => 'from-purple-500/10 to-indigo-500/5 border-purple-200/50',
            'success' => 'from-emerald-500/10 to-teal-500/5 border-emerald-200/50',
            'info' => 'from-blue-500/10 to-cyan-500/5 border-blue-200/50',
            'warning' => 'from-amber-500/10 to-orange-500/5 border-amber-200/50',
        ];
        
        $textColors = [
            'primary' => 'text-purple-700',
            'success' => 'text-emerald-700',
            'info' => 'text-blue-700',
            'warning' => 'text-amber-700',
        ];

        $iconColors = [
            'primary' => 'text-purple-500',
            'success' => 'text-emerald-500',
            'info' => 'text-blue-500',
            'warning' => 'text-amber-500',
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach ($this->getStats() as $stat)
            @php
                $color = $stat['color'] ?? 'primary';
                $gradient = $gradients[$color] ?? $gradients['primary'];
                $textColor = $textColors[$color] ?? $textColors['primary'];
                $iconColor = $iconColors[$color] ?? $iconColors['primary'];
            @endphp
            
            <div @class([
                "fi-card p-8 flex flex-col justify-between h-44 bg-gradient-to-br transition-all duration-300 hover:shadow-lg hover:-translate-y-1",
                $gradient
            ])>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-[0.15em]">{{ $stat['label'] }}</span>
                    @if($stat['icon'])
                        <div class="p-3 rounded-2xl bg-white/60 shadow-sm">
                            <x-filament::icon
                                :icon="$stat['icon']"
                                @class(["h-6 w-6", $iconColor])
                            />
                        </div>
                    @endif
                </div>
                
                <div class="flex items-baseline gap-3">
                    <span class="text-4xl font-extrabold text-slate-900 tracking-tighter">{{ $stat['value'] }}</span>
                    @if($stat['description'])
                        <span @class([
                            "text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider bg-white/80 shadow-sm",
                            $textColor
                        ])>
                            {{ $stat['description'] }}
                        </span>
                    @endif
                </div>
                
                <div class="mt-auto pt-4 border-t border-white/40">
                    <div class="flex items-center gap-2">
                        <div @class(["h-2 w-2 rounded-full animate-pulse", "bg-".$color."-500"])></div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Real-time Performance</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-filament-widgets::widget>
