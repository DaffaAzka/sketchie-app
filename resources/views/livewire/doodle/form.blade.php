<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Storage;
use App\Models\Submission;

new class extends Component {
    public string $username = '';
    public string $content = '';
    public string $drawing = '';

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

        Submission::create([]);

        $this->reset(['content', 'drawing']);
        session()->flash('success', 'Terkirim!');
    }
}; ?>

<div class="max-w-xl mx-auto p-6 rounded-xl shadow dark:bg-neutral-900 space-y-4">
    <h2 class="text-lg font-semibold">Send your message to</h2>

    <flux:input wire:model label="Content" description="Write your messages to " />

    <div class="rounded space-y-2">
        <canvas id="sketchPad" class="border bg-white rounded w-full cursor-crosshair"></canvas>

        <label class="text-sm text-gray-600 flex items-center gap-2 dark:text-gray-400">
            Width
            <input id="widthSlider" type="range" min="1" max="12" value="3" class="w-32">
        </label>
        <div class="flex items-center gap-3 mt-2 flex-wrap">
            <flux:button type="button" id="btnUndo">Undo</flux:button>
            <flux:button type="button" id="btnClear">Clear</flux:button>
            <flux:button type="button" id="btnSaveDoodle">Save Doodle</flux:button>
        </div>
    </div>

    <input type="hidden" id="drawingInput" wire:model="drawing" />

    <button wire:click="save" class="w-full px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
        Submit
    </button>
</div>

<!-- Signature Pad -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
<script>
    const canvas = document.getElementById('sketchPad');
    const ctx = canvas.getContext('2d');

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const cssWidth = canvas.clientWidth; // width dari CSS
        const cssHeight = canvas.clientHeight || 220; // fallback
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
        _dataCache = signaturePad.toData();
    }

    document.addEventListener('DOMContentLoaded', initPad);
    window.addEventListener('resize', () => {
        _dataCache = signaturePad.toData();
        initPad();
    });

    const widthSlider = document.getElementById('widthSlider');
    widthSlider.addEventListener('input', (e) => {
        const w = parseFloat(e.target.value);
        signaturePad.minWidth = w;
        signaturePad.maxWidth = w;
    });

    document.getElementById('btnUndo').addEventListener('click', () => {
        const data = signaturePad.toData();
        if (data.length) {
            data.pop();
            signaturePad.fromData(data);
            _dataCache = data;
        }
    });

    document.getElementById('btnClear').addEventListener('click', () => {
        signaturePad.clear();
        _dataCache = [];
        document.getElementById('drawingInput').value = '';
        document.getElementById('drawingInput').dispatchEvent(new Event('input'));
    });

    document.getElementById('btnSaveDoodle').addEventListener('click', () => {
        if (!signaturePad.isEmpty()) {
            const dataUrl = signaturePad.toDataURL('image/png');
            const hidden = document.getElementById('drawingInput');
            hidden.value = dataUrl;
            hidden.dispatchEvent(new Event('input'));
        }
    });
</script>
