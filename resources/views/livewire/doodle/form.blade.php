<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Storage;
use App\Models\Submission;
use App\Models\Profile;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.doodle')] class extends Component {
    public string $username = '';
    public string $content = '';
    public string $drawing = '';

    public ?Profile $user = null;

    public function mount($username)
    {
        $this->username = $username;
        $this->user = Profile::where('username', $username)->firstOrFail();

        if (!$this->user) {
            abort(404, 'User not found');
        }
    }

    public function save()
    {
        // if ($this->content === '' && $this->drawing === '') {
        //     session()->flash('error', 'Isi pesan atau gambar dulu ya.');
        //     return;
        // }

        $imagePath = null;
        if ($this->drawing) {
            $data = preg_replace('#^data:image/\w+;base64,#i', '', $this->drawing);
            $fileName = 'doodles/' . uniqid() . '.png';
            Storage::disk('public')->put($fileName, base64_decode($data));
            $imagePath = $fileName;
        }

        $kind = 'both';
        if ($this->content && !$this->drawing) {
            $kind = 'text';
        } elseif (!$this->content && $this->drawing) {
            $kind = 'doodle';
        }

        Submission::create([
            'user_id' => $this->user->user->id,
            'content' => $this->content,
            'image_url' => $imagePath,
            'ip_address' => request()->ip(),
            'is_published' => false,
            'is_pinned' => false,
            'kind' => $kind,
        ]);

        $this->reset(['content', 'drawing']);
        session()->flash('success', 'Terkirim!');
    }
}; ?>

<div class="lg:min-w-xl max-w-4xl mx-auto p-6 rounded-xl shadow bg-white dark:bg-neutral-900 space-y-4">
    <h2 class="text-lg font-semibold">Send your message to {{ $this->user->user->name }}</h2>

    <flux:input wire:model="content" label="Content" description="Write your messages to " />

    <div class="rounded space-y-2">
        <canvas id="sketchPad" class="border bg-white rounded w-full cursor-crosshair"></canvas>

        <label class="text-sm text-gray-600 flex items-center gap-2 dark:text-gray-400">
            Width
            <input id="widthSlider" type="range" min="1" max="12" value="3" class="w-32">
        </label>

        <div class="flex items-center gap-3 mt-2 flex-wrap">
            <flux:button type="button" id="btnUndo">Undo</flux:button>
            <flux:button type="button" id="btnClear">Clear</flux:button>
        </div>
    </div>

    <input type="hidden" id="drawingInput" wire:model="drawing" />

    <flux:button type="submit" wire:click="save" class="w-full" variant="primary">
        Send to {{ $this->user->user->name }}
    </flux:button>
</div>

<!-- Signature Pad -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
<script>
    const canvas = document.getElementById('sketchPad');
    const ctx = canvas.getContext('2d');

    function syncDrawingToHidden() {
        const hidden = document.getElementById('drawingInput');
        if (!signaturePad || signaturePad.isEmpty()) {
            hidden.value = '';
        } else {
            hidden.value = signaturePad.toDataURL('image/png');
        }
        hidden.dispatchEvent(new Event('input'));
    }

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const cssWidth = canvas.clientWidth;
        const cssHeight = canvas.clientHeight || 220;
        canvas.width = cssWidth * ratio;
        canvas.height = cssHeight * ratio;
        canvas.style.width = cssWidth + 'px';
        canvas.style.height = cssHeight + 'px';
        ctx.scale(ratio, ratio);
        if (signaturePad && _dataCache) signaturePad.fromData(_dataCache);
    }

    let signaturePad;
    let _dataCache = [];

    function initPad() {
        resizeCanvas();
        signaturePad = new SignaturePad(canvas, {
            minWidth: 3,
            maxWidth: 3,
            penColor: '#111827'
        });

        signaturePad.onEnd = () => {
            _dataCache = signaturePad.toData();
            syncDrawingToHidden();
        };

        _dataCache = signaturePad.toData();
    }

    document.addEventListener('DOMContentLoaded', initPad);
    window.addEventListener('resize', () => {
        _dataCache = signaturePad ? signaturePad.toData() : [];
        initPad();
        // Setelah resize, sinkronkan lagi
        syncDrawingToHidden();
    });

    const widthSlider = document.getElementById('widthSlider');
    widthSlider.addEventListener('input', (e) => {
        const w = parseFloat(e.target.value);
        if (signaturePad) {
            signaturePad.minWidth = w;
            signaturePad.maxWidth = w;
        }
    });

    document.getElementById('btnUndo').addEventListener('click', () => {
        if (!signaturePad) return;
        const data = signaturePad.toData();
        if (data.length) {
            data.pop();
            signaturePad.fromData(data);
            _dataCache = data;
            syncDrawingToHidden();
        }
    });

    document.getElementById('btnClear').addEventListener('click', () => {
        if (!signaturePad) return;
        signaturePad.clear();
        _dataCache = [];
        syncDrawingToHidden();
    });

    ['pointerup', 'mouseup', 'touchend', 'mouseleave'].forEach(evt => {
        canvas.addEventListener(evt, () => {
            if (signaturePad) {
                _dataCache = signaturePad.toData();
                syncDrawingToHidden();
            }
        }, { passive: true });
    });
</script>
