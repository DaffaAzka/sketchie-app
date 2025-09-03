<?php

use Livewire\Volt\Component;
use App\Models\Submission;

new class extends Component {
    /** @var Submission|array */
    public $submission;

    public function mount($submission)
    {
        $this->submission = $submission;
    }
};
?>

<div
    class="group rounded-2xl border border-neutral-200/60 dark:border-neutral-800 dark:bg-neutral-900 shadow-sm hover:shadow-xl transition-shadow duration-300
            overflow-hidden h-full flex flex-col">
    @php
        $img = $submission['image_url'] ?? ($submission->image_url ?? null);
        $content = $submission['content'] ?? ($submission->content ?? '');
        $created = $submission['created_at'] ?? ($submission->created_at ?? null);
    @endphp

    @if ($img)
        <div class=" bg-neutral-100">
            <img src="{{ asset('storage/' . $img) }}" alt=""
                class="object-cover transition-transform duration-300 group-hover:scale-[1.02]" />
        </div>
    @endif

    <div class="p-4 flex-1 flex flex-col">
        <p class="text-sm text-neutral-800 dark:text-neutral-100 leading-relaxed">
            {{ $content }}
        </p>
        @if ($created)
            <div class="mt-3 text-xs text-neutral-500 dark:text-neutral-400">
                {{ \Carbon\Carbon::parse($created)->diffForHumans() }}
            </div>
        @endif
    </div>
</div>
