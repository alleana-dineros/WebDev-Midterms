@props(['status'])

@if(!$status)
    <span class="badge bg-secondary-subtle text-secondary">
        No status
    </span>
@elseif($status->name === 'online')
    <span class="badge bg-success-subtle text-success">
        {{ $status->display_name }}
    </span>
@else
    <span class="badge bg-secondary-subtle text-secondary">
        {{ $status->display_name }}
    </span>
@endif