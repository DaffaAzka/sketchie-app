<?php

use Livewire\Volt\Component;
use App\Models\Submission;
new class extends Component {

public array $messages = [];

public function mount() {
    $this->messages = Submission::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get()->toArray();
    // dd($this->messages);
}


}; ?>

<div>
    @foreach ($messages as $message)
        <livewire:messages.card :submission="$message" :key="$message['id']" />
    @endforeach
</div>
