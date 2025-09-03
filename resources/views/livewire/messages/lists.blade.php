<?php

use Livewire\Volt\Component;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    protected $queryString = ['page'];
    public int $perPage = 3;

    public function getMessagesProperty()
    {
        return Submission::select('id', 'content', 'image_url', 'created_at')->where('user_id', Auth::id())->latest()->paginate($this->perPage);
    }
};
?>

<div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($this->messages as $message)
            <div class="h-full">
                <livewire:messages.card :submission="$message" :key="$message->id" />
            </div>
        @empty
            <div class="col-span-full text-center text-neutral-500 dark:text-neutral-400">
                Belum ada doodle.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $this->messages->links() }}
    </div>
</div>
