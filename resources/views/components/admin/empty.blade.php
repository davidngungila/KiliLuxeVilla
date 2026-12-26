@props(['icon' => 'dot', 'title' => 'Nothing here yet', 'text' => null])

<div class="empty-state">
    <span class="empty-ico"><x-admin.icon :name="$icon" /></span>
    <h4>{{ $title }}</h4>
    @if ($text)
        <p>{{ $text }}</p>
    @endif
    @isset($actions)
        <div style="margin-top:14px;">{{ $actions }}</div>
    @endisset
</div>
