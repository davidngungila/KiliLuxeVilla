@props(['id', 'title' => '', 'size' => ''])

<div class="modal-backdrop" id="{{ $id }}" onclick="if (event.target === this) AdminUI.closeModal('{{ $id }}')">
    <div class="modal {{ $size }}">
        <div class="modal-head">
            <h3>{{ $title }}</h3>
            <button type="button" class="modal-close" onclick="AdminUI.closeModal('{{ $id }}')" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">{{ $slot }}</div>
        @isset($foot)
            <div class="modal-foot">{{ $foot }}</div>
        @endisset
    </div>
</div>
