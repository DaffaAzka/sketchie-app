<?php

use Livewire\Volt\Component;
use App\Models\Submission;

new class extends Component {
    //
    public array $submission = [];

    public function mount($submission)
    {
        $this->submission = $submission;
    }
}; ?>

<div>

    <div class="dark:bg-neutral-900 shadow-xl">
        <div class="p-4">
            @if ($submission["image_url"])
                <img src="{{ asset('/storage/' . $submission["image_url"]) }}" alt="">
            @endif
            <div class="text-sm font-medium text-gray-900 dark:text-white">
                {{ $submission["content"] }}
            </div>
        </div>
    </div>

</div>
