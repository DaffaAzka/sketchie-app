<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $drawing_data = '';
}; ?>

<div>
    <div wire:ignore x-data x-init="const el = $refs.canvas;
    if (!el.style.height) el.style.height = '320px';
    const lc = LC.init(el, {
        imageURLPrefix: 'https://unpkg.com/literallycanvas/lib/img',
        toolbarPosition: 'bottom',
        backgroundColor: '#fff'
    });
    el._lc = lc;">
        <div x-ref="canvas" class="w-full border rounded"></div>

        <button type="button" class="mt-3 px-3 py-2 bg-blue-600 text-white rounded"
            @click="
            const lc = $refs.canvas._lc;
            if (lc) {
              const snap = JSON.stringify(lc.getSnapshot());
              $wire.set('drawing_data', snap);
              $wire.call('save');
            }
          ">
            Save
        </button>
    </div>

</div>
